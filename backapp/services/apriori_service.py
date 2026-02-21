"""
Apriori Service
Menjalankan algoritma Apriori menggunakan mlxtend
untuk menghasilkan association rules.
"""
import pandas as pd
import logging
from mlxtend.frequent_patterns import apriori, association_rules
from mlxtend.preprocessing import TransactionEncoder

logger = logging.getLogger(__name__)


def run_apriori(df_clean: pd.DataFrame, min_support: float = 0.01, min_confidence: float = 0.1) -> pd.DataFrame:
    """
    Menjalankan algoritma Apriori pada data yang sudah bersih.
    
    Args:
        df_clean: DataFrame dengan kolom 'transaction_id' dan 'item'
        min_support: Minimum support threshold
        min_confidence: Minimum confidence threshold
        
    Returns:
        DataFrame dengan association rules (antecedents, consequents, support, confidence, lift)
    """
    logger.info(f"Memulai Apriori analysis (min_support={min_support}, min_confidence={min_confidence})")
    
    # Group items by transaction
    transactions = df_clean.groupby('transaction_id')['item'].apply(list).tolist()
    logger.info(f"Total transaksi: {len(transactions)}")
    
    if len(transactions) == 0:
        raise ValueError("Tidak ada transaksi yang ditemukan dalam data")
    
    # Encode transactions to one-hot format
    te = TransactionEncoder()
    te_array = te.fit_transform(transactions)
    df_encoded = pd.DataFrame(te_array, columns=te.columns_)
    
    logger.info(f"Total item unik: {len(te.columns_)}")
    
    # Run Apriori to find frequent itemsets
    frequent_itemsets = apriori(df_encoded, min_support=min_support, use_colnames=True)
    
    if len(frequent_itemsets) == 0:
        logger.warning("Tidak ditemukan frequent itemsets. Coba turunkan min_support.")
        # Try with lower support
        frequent_itemsets = apriori(df_encoded, min_support=0.005, use_colnames=True)
        if len(frequent_itemsets) == 0:
            raise ValueError("Tidak ditemukan frequent itemsets meskipun dengan support sangat rendah")
    
    logger.info(f"Frequent itemsets ditemukan: {len(frequent_itemsets)}")
    
    # Generate association rules
    rules = association_rules(frequent_itemsets, metric="confidence", min_threshold=min_confidence, num_itemsets=len(frequent_itemsets))
    
    if len(rules) == 0:
        logger.warning("Tidak ditemukan association rules. Coba turunkan min_confidence.")
        rules = association_rules(frequent_itemsets, metric="confidence", min_threshold=0.05, num_itemsets=len(frequent_itemsets))
    
    logger.info(f"Association rules ditemukan: {len(rules)}")
    
    # Format output
    rules_formatted = pd.DataFrame({
        'antecedents': rules['antecedents'].apply(lambda x: ', '.join(list(x))),
        'consequents': rules['consequents'].apply(lambda x: ', '.join(list(x))),
        'support': rules['support'].round(6),
        'confidence': rules['confidence'].round(6),
        'lift': rules['lift'].round(6),
    })
    
    # Sort by lift descending
    rules_formatted = rules_formatted.sort_values('lift', ascending=False).reset_index(drop=True)
    
    return rules_formatted


def get_rules_summary(rules_df: pd.DataFrame) -> str:
    """
    Membuat ringkasan rules untuk dikirim ke OpenAI.
    
    Args:
        rules_df: DataFrame hasil dari run_apriori
        
    Returns:
        String ringkasan
    """
    summary = f"Total rules ditemukan: {len(rules_df)}\n\n"
    summary += f"Statistik:\n"
    summary += f"- Support range: {rules_df['support'].min():.4f} - {rules_df['support'].max():.4f}\n"
    summary += f"- Confidence range: {rules_df['confidence'].min():.4f} - {rules_df['confidence'].max():.4f}\n"
    summary += f"- Lift range: {rules_df['lift'].min():.4f} - {rules_df['lift'].max():.4f}\n\n"
    
    # Top 20 rules by lift
    top_rules = rules_df.head(20)
    summary += "Top 20 Rules (by Lift):\n"
    for idx, row in top_rules.iterrows():
        summary += f"  {idx+1}. {row['antecedents']} → {row['consequents']} "
        summary += f"(support={row['support']:.4f}, confidence={row['confidence']:.4f}, lift={row['lift']:.4f})\n"
    
    return summary
