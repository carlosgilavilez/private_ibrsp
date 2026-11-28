"""Package the member-view feature without replacing live data, credentials or private files."""
from datetime import datetime, timezone
from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile, ZipInfo
import hashlib
import json

root = Path(__file__).resolve().parent.parent
now = datetime.now(timezone.utc)
paths = [
    'app/Models/User.php',
    'app/Models/Member.php',
    'app/Models/Arquivo.php',
    'app/Http/Controllers/ProfileController.php',
    'app/Http/Controllers/UserController.php',
    'app/Http/Controllers/MemberViewController.php',
    'app/Http/Middleware/PortalRole.php',
    'routes/web.php',
    'resources/views/layouts/app.blade.php',
    'resources/views/errors/403.blade.php',
    'resources/css/app.css',
]
files = {'ibrsp-app/' + p: root / p for p in paths}
files.update({'public_html/build/' + p.relative_to(root / 'public/build').as_posix(): p
              for p in (root / 'public/build').rglob('*') if p.is_file()})
output = root / 'storage/app/private/releases' / f'ibrsp-member-view-{now:%Y%m%d-%H%M%S}.zip'
with ZipFile(output, 'x', compression=ZIP_DEFLATED) as archive:
    for name, source in files.items():
        assert '.env' not in name and not name.endswith(('.sqlite', '.db'))
        entry = ZipInfo(name, now.timetuple()[:6])
        entry.compress_type = ZIP_DEFLATED
        archive.writestr(entry, source.read_bytes())
report = {
    'archive': str(output), 'sha256': hashlib.sha256(output.read_bytes()).hexdigest(),
    'bytes': output.stat().st_size, 'files': len(files),
    'database_included': False, 'environment_included': False,
}
report_dir = root / 'storage/app/private/project-context/member-view-20261128'
report_dir.mkdir(parents=True, exist_ok=True)
(report_dir / 'release-report.json').write_text(json.dumps(report, indent=2), encoding='utf-8')
print(json.dumps(report, indent=2))
