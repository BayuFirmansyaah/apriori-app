"""
Apriori App – Python Backend Service
FastAPI entry point untuk menerima file dan menjalankan pipeline analisis.
"""
import warnings
warnings.filterwarnings("ignore", category=DeprecationWarning)
warnings.filterwarnings("ignore", category=UserWarning)
import os
import shutil
import logging
import threading
from fastapi import FastAPI, UploadFile, File, Form, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from dotenv import load_dotenv

from services.pipeline import run_pipeline

# Load environment
load_dotenv()

# Configure logging
logging.basicConfig(
    level=logging.INFO,
    format='%(asctime)s - %(name)s - %(levelname)s - %(message)s'
)
logger = logging.getLogger(__name__)

# Create FastAPI app
app = FastAPI(
    title="Apriori App - Python Backend",
    description="Backend service untuk analisis Market Basket menggunakan algoritma Apriori",
    version="1.0.0"
)

# CORS middleware
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Ensure uploads directory exists
UPLOAD_DIR = os.path.join(os.path.dirname(__file__), "uploads")
os.makedirs(UPLOAD_DIR, exist_ok=True)


@app.get("/api/health")
def health_check():
    """Health check endpoint."""
    return {"status": "ok", "service": "apriori-python-backend"}


@app.post("/api/analyze")
async def analyze(
    file: UploadFile = File(...),
    activity_id: int = Form(...)
):
    """
    Menerima file dan menjalankan pipeline analisis secara async.
    
    Args:
        file: File Excel/CSV yang diupload
        activity_id: ID aktivitas dari Laravel
        
    Returns:
        Konfirmasi bahwa proses telah dimulai
    """
    # Validate file extension
    allowed_extensions = ['.csv', '.xls', '.xlsx']
    file_ext = os.path.splitext(file.filename)[1].lower()
    
    if file_ext not in allowed_extensions:
        raise HTTPException(
            status_code=400,
            detail=f"Format file tidak didukung: {file_ext}. Gunakan: {', '.join(allowed_extensions)}"
        )
    
    # Save uploaded file
    file_path = os.path.join(UPLOAD_DIR, f"activity_{activity_id}{file_ext}")
    
    try:
        with open(file_path, "wb") as buffer:
            shutil.copyfileobj(file.file, buffer)
        logger.info(f"File saved: {file_path}")
    except Exception as e:
        raise HTTPException(status_code=500, detail=f"Gagal menyimpan file: {str(e)}")
    
    # Run pipeline in background thread
    def background_task():
        try:
            run_pipeline(activity_id, file_path)
        except Exception as e:
            logger.error(f"Background pipeline error: {str(e)}")
    
    thread = threading.Thread(target=background_task)
    thread.start()
    
    return {
        "success": True,
        "message": "Analisis sedang diproses",
        "activity_id": activity_id,
    }


if __name__ == "__main__":
    import uvicorn
    
    host = os.getenv("PYTHON_HOST", "0.0.0.0")
    port = int(os.getenv("PYTHON_PORT", "5000"))
    
    uvicorn.run(app, host=host, port=port)
