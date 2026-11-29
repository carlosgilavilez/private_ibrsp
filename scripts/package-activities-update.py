"""Package prayer/activity modules and their production dependencies without live data."""
from datetime import datetime, timezone
from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile, ZipInfo
import hashlib
import json
import sys

root = Path(__file__).resolve().parent.parent
assert set(sys.argv[1:]) <= {'--code-only'}, 'Unknown option'
include_vendor = '--code-only' not in sys.argv
runtime = root / 'storage/app/private/activities-pdf-runtime'
assert (runtime / 'composer.lock').read_bytes() == (root / 'composer.lock').read_bytes(), 'Stale runtime lock'
installed = json.loads((runtime / 'vendor/composer/installed.json').read_text(encoding='utf-8'))
assert installed['dev'] is False, 'Development dependencies must not be deployed'
versions = {package['name']: package['version'] for package in installed['packages']}
assert versions['dompdf/dompdf'] == 'v3.1.6'
assert versions['laravel/framework'] == 'v12.74.0'
audit = json.loads((root / 'storage/app/private/project-context/member-view-20261128/composer-audit-after.json').read_text(encoding='utf-8-sig'))
assert not audit['advisories'] and not audit['abandoned'], 'Review Composer audit before packaging'

paths = [
    'app/Models/User.php', 'app/Models/Member.php', 'app/Models/Arquivo.php', 'app/Models/Announcement.php',
    'app/Http/Controllers/MuralController.php', 'app/Http/Controllers/CalendarController.php',
    'app/Http/Controllers/AnnouncementController.php', 'app/Http/Controllers/DashboardController.php',
    'app/Support/CommunityWall.php', 'app/Support/ChurchCalendar.php', 'app/Support/YouTubeLink.php',
    'config/community.php', 'database/migrations/2026_11_29_000005_extend_announcements_for_wall_and_calendar.php',
    'app/Http/Controllers/ProfileController.php', 'app/Http/Controllers/UserController.php',
    'app/Http/Controllers/MembroController.php',
    'app/Http/Controllers/MemberViewController.php', 'app/Http/Middleware/PortalRole.php',
    'app/Http/Controllers/CommunityFormController.php', 'app/Http/Controllers/PrayerRequestController.php',
    'app/Support/PrayerPdf.php', 'routes/web.php', 'composer.json', 'composer.lock',
    'resources/views/layouts/app.blade.php', 'resources/views/layouts/portal-nav.blade.php',
    'resources/views/layouts/guest.blade.php', 'resources/views/auth/login.blade.php',
    'resources/views/errors/403.blade.php', 'resources/views/dashboard.blade.php',
    'resources/views/forms/attachment.blade.php', 'resources/views/forms/edit.blade.php',
    'resources/views/forms/index.blade.php', 'resources/views/forms/responses.blade.php',
    'resources/views/forms/show.blade.php', 'resources/views/prayers/form.blade.php',
    'resources/views/prayers/index.blade.php', 'resources/views/prayers/report.blade.php',
    'resources/views/prayers/received.blade.php',
    'resources/views/membros/index.blade.php', 'resources/views/membros/edit.blade.php',
    'resources/views/membros/fields.blade.php', 'resources/views/membros/dialog.blade.php',
    'resources/views/prayers/dialog.blade.php', 'resources/views/prayers/fields.blade.php',
    'resources/views/forms/dialog.blade.php', 'resources/views/forms/participation.blade.php',
    'resources/views/components/portal-form-dialog.blade.php',
    'resources/views/components/icon.blade.php', 'resources/views/components/video-preview.blade.php',
    'resources/views/wall/index.blade.php', 'resources/views/wall/show.blade.php',
    'resources/views/wall/form.blade.php', 'resources/views/wall/fields.blade.php', 'resources/views/wall/dialog.blade.php',
    'resources/views/calendar/index.blade.php', 'resources/views/files/show.blade.php', 'resources/views/files/index.blade.php',
    'resources/css/app.css', 'resources/js/app.js', 'resources/js/portal-forms.js',
]
files = {'ibrsp-app/' + name: root / name for name in paths}
if include_vendor:
    files.update({'ibrsp-app/vendor/' + path.relative_to(runtime / 'vendor').as_posix(): path
                  for path in (runtime / 'vendor').rglob('*') if path.is_file()})
files.update({'public_html/build/' + path.relative_to(root / 'public/build').as_posix(): path
              for path in (root / 'public/build').rglob('*') if path.is_file()})
assert all(source.is_file() for source in files.values())
assert all(not name.startswith('ibrsp-app/storage/') and (not name.startswith('ibrsp-app/database/') or name.startswith('ibrsp-app/database/migrations/')) and '.env' not in Path(name).name
           and not name.endswith(('.sqlite', '.db')) for name in files)
manifest = json.loads((root / 'public/build/manifest.json').read_text(encoding='utf-8'))
css = manifest['resources/css/app.css']['file']
assert css.endswith('.css') and (root / 'public/build' / css).is_file()

now = datetime.now(timezone.utc)
prefix = 'ibrsp-prayers-activities' if include_vendor else 'ibrsp-portal-dialogs'
output = root / 'storage/app/private/releases' / f'{prefix}-{now:%Y%m%d-%H%M%S}.zip'
with ZipFile(output, 'x', compression=ZIP_DEFLATED) as archive:
    for name, source in sorted(files.items()):
        entry = ZipInfo(name, now.timetuple()[:6])
        entry.compress_type = ZIP_DEFLATED
        archive.writestr(entry, source.read_bytes())
with ZipFile(output) as archive:
    assert archive.testzip() is None
report = {
    'archive': str(output), 'sha256': hashlib.sha256(output.read_bytes()).hexdigest(),
    'bytes': output.stat().st_size, 'files': len(files), 'css': css,
    'database_included': False, 'environment_included': False, 'production_vendor': include_vendor,
    'versions': {name: versions[name] for name in ['laravel/framework', 'dompdf/dompdf']},
}
report_dir = root / 'storage/app/private/project-context/activities-20261128'
report_dir.mkdir(parents=True, exist_ok=True)
(report_dir / ('release-report.json' if include_vendor else 'dialogs-release-report.json')).write_text(json.dumps(report, indent=2), encoding='utf-8')
print(json.dumps(report, indent=2))
