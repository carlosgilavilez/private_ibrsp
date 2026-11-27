"""Prepare a Blade-only update with explicit UTC timestamps for Hostinger extraction."""
from datetime import datetime, timezone
from pathlib import Path
from zipfile import ZipFile, ZipInfo, ZIP_DEFLATED

root = Path(__file__).resolve().parent.parent
now = datetime.now(timezone.utc)
output = root / "storage/app/private/releases" / f"ibrsp-views-{now:%Y%m%d-%H%M%S}.zip"
views = (
    "layouts/app.blade.php",
    "auth/login.blade.php",
    "auth/forgot-password.blade.php",
    "dashboard.blade.php",
    "errors/403.blade.php",
)
with ZipFile(output, "x", compression=ZIP_DEFLATED) as archive:
    for view in views:
        source = root / "resources/views" / view
        info = ZipInfo("ibrsp-app/resources/views/" + view, now.timetuple()[:6])
        info.compress_type = ZIP_DEFLATED
        archive.writestr(info, source.read_bytes())
print(output)
