"""
Pipeline Logger
Modul untuk mengirim log terstruktur dari pipeline Python ke Laravel.
Setiap operasi dicatat dengan level, step, duration, dan context metadata.
"""
import time
import traceback
import psutil
import requests
import logging
from typing import Optional, Any
from datetime import datetime, timezone
from contextlib import contextmanager
from dotenv import load_dotenv
import os

load_dotenv()
logger = logging.getLogger(__name__)

LARAVEL_API_URL = os.getenv("LARAVEL_API_URL", "http://localhost:8000")

# Buffer logs and send in batches for performance
_log_buffer: list[dict] = []
_current_activity_id: Optional[int] = None


def _get_memory_mb() -> float:
    """Get current process memory usage in MB."""
    try:
        process = psutil.Process(os.getpid())
        return round(process.memory_info().rss / (1024 * 1024), 2)
    except Exception:
        return 0.0


def _now_iso() -> str:
    """Get current timestamp in ISO format."""
    return datetime.now(timezone.utc).isoformat()


def init(activity_id: int):
    """Initialize logger for a specific activity."""
    global _current_activity_id, _log_buffer
    _current_activity_id = activity_id
    _log_buffer = []


def log(
    level: str,
    step: str,
    message: str,
    context: Optional[dict] = None,
    duration_ms: Optional[float] = None,
):
    """
    Add a log entry to the buffer.
    
    Args:
        level: debug, info, warning, error, critical
        step: Pipeline step name (read_file, normalize, clean, apriori, report, system)
        message: Human-readable message
        context: Optional structured metadata dict
        duration_ms: Optional duration in milliseconds
    """
    entry = {
        "level": level,
        "step": step,
        "message": message,
        "context": context or {},
        "duration_ms": duration_ms,
        "memory_mb": _get_memory_mb(),
        "logged_at": _now_iso(),
    }
    _log_buffer.append(entry)
    
    # Also log locally
    log_fn = getattr(logger, level, logger.info)
    log_fn(f"[{step}] {message}")


def info(step: str, message: str, **ctx):
    log("info", step, message, context=ctx if ctx else None)


def debug(step: str, message: str, **ctx):
    log("debug", step, message, context=ctx if ctx else None)


def warning(step: str, message: str, **ctx):
    log("warning", step, message, context=ctx if ctx else None)


def error(step: str, message: str, **ctx):
    log("error", step, message, context=ctx if ctx else None)


def critical(step: str, message: str, **ctx):
    log("critical", step, message, context=ctx if ctx else None)


@contextmanager
def timed_operation(step: str, message: str, context: Optional[dict] = None):
    """
    Context manager to automatically measure duration of an operation.
    
    Usage:
        with pipeline_logger.timed_operation("apriori", "Running Apriori algorithm"):
            result = run_apriori(df)
    """
    start = time.perf_counter()
    mem_start = _get_memory_mb()
    
    info(step, f"▶ Mulai: {message}", **({} if context is None else context))
    
    try:
        yield
        
        duration_ms = (time.perf_counter() - start) * 1000
        mem_end = _get_memory_mb()
        mem_delta = round(mem_end - mem_start, 2)
        
        log("info", step, f"✓ Selesai: {message}", context={
            "duration_formatted": _format_duration(duration_ms),
            "memory_delta_mb": mem_delta,
            **(context or {}),
        }, duration_ms=round(duration_ms, 2))
        
    except Exception as e:
        duration_ms = (time.perf_counter() - start) * 1000
        
        log("error", step, f"✗ Gagal: {message} — {str(e)}", context={
            "error_type": type(e).__name__,
            "error_message": str(e),
            "traceback": traceback.format_exc(),
            "duration_formatted": _format_duration(duration_ms),
            **(context or {}),
        }, duration_ms=round(duration_ms, 2))
        
        raise


def log_data_stats(step: str, label: str, rows: int, cols: int = 0, sample: Any = None):
    """Log data statistics (row count, column count, sample preview)."""
    ctx = {"rows": rows, "columns": cols}
    if sample is not None:
        ctx["sample_preview"] = str(sample)[:500]
    info(step, f"📊 {label}: {rows:,} baris, {cols} kolom", **ctx)


def log_code(step: str, label: str, code: str):
    """Log generated code from OpenAI."""
    info(step, f"🤖 AI Generated Code: {label}", code=code[:2000], code_lines=code.count('\n') + 1)


def log_api_call(step: str, label: str, model: str, tokens_used: int = 0):
    """Log an OpenAI API call."""
    info(step, f"🔗 API Call: {label}", model=model, tokens_used=tokens_used)


def flush():
    """Send all buffered logs to Laravel."""
    global _log_buffer
    
    if not _log_buffer or not _current_activity_id:
        return
    
    try:
        response = requests.post(
            f"{LARAVEL_API_URL}/api/activity/{_current_activity_id}/logs",
            json={"logs": _log_buffer},
            timeout=15
        )
        response.raise_for_status()
        logger.info(f"Flushed {len(_log_buffer)} log entries to Laravel")
    except Exception as e:
        logger.error(f"Failed to flush logs: {str(e)}")
    finally:
        _log_buffer = []


def flush_partial():
    """Flush logs if buffer is getting large (> 20 entries)."""
    if len(_log_buffer) > 20:
        flush()


def _format_duration(ms: float) -> str:
    """Format duration to human-readable string."""
    if ms < 1000:
        return f"{ms:.0f}ms"
    elif ms < 60000:
        return f"{ms/1000:.2f}s"
    else:
        minutes = int(ms // 60000)
        seconds = (ms % 60000) / 1000
        return f"{minutes}m {seconds:.1f}s"
