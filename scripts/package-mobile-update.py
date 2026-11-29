"""Package the reviewed mobile interface; preserve the current server database and environment."""
from datetime import datetime, timezone
from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile, ZipInfo
import hashlib
import json
import sys

root = Path(__file__).resolve().parent.parent
assert set(sys.argv[1:]) <= {'--entry-only'}, 'Unknown option'
entry_only = '--entry-only' in sys.argv
now = datetime.now(timezone.utc)
paths = [
    'app/Http/Controllers/MembroController.php',
    'app/Support/MemberPortraits.php',
    'resources/css/app.css',
    'resources/views/layouts/guest.blade.php',
    'resources/views/auth/login.blade.php',
    'resources/views/auth/confirm-password.blade.php',
    'resources/views/auth/reset-password.blade.php',
    'resources/views/profile/edit.blade.php',
    'resources/views/profile/partials/update-profile-information-form.blade.php',
    'resources/views/profile/partials/update-password-form.blade.php',
    'resources/views/profile/partials/delete-user-form.blade.php',
    'resources/views/forms/edit.blade.php',
    'resources/views/membros/index.blade.php',
    'resources/views/membros/edit.blade.php', 'resources/views/membros/fields.blade.php',
    'resources/views/membros/dialog.blade.php',
    'resources/views/components/text-input.blade.php',
    'resources/views/components/input-label.blade.php',
    'resources/views/components/input-error.blade.php',
    'resources/views/components/primary-button.blade.php',
    'resources/views/components/secondary-button.blade.php',
    'resources/views/components/danger-button.blade.php',
    'resources/views/components/auth-session-status.blade.php',
    'resources/views/components/modal.blade.php',
]
if entry_only:
    paths = [
        'app/Http/Controllers/Auth/AuthenticatedSessionController.php',
        'resources/css/app.css', 'resources/js/app.js',
        'resources/views/layouts/guest.blade.php', 'resources/views/layouts/app.blade.php',
        'resources/views/auth/login.blade.php',
    ]
files = {'ibrsp-app/' + p: root / p for p in paths}
files.update({'ibrsp-app/resources/fonts/' + p.name: p
              for p in (root / 'resources/fonts').glob('*') if p.is_file()})
files['public_html/third-party-notices.txt'] = root / 'public/third-party-notices.txt'
files.update({'public_html/licenses/' + p.name: p
              for p in (root / 'public/licenses').glob('*') if p.is_file()})
# The framing map is private presentation metadata for portraits already on this server.
framing = root / 'storage/app/private/membros/portrait-framing.json'
if not entry_only and framing.is_file():
    files['ibrsp-app/storage/app/private/membros/portrait-framing.json'] = framing
files.update({'public_html/build/' + p.relative_to(root / 'public/build').as_posix(): p
              for p in (root / 'public/build').rglob('*') if p.is_file()})
release_dir = root / 'storage/app/private/releases'
release_dir.mkdir(parents=True, exist_ok=True)
prefix = 'ibrsp-entry-ui' if entry_only else 'ibrsp-mobile-ui'
output = release_dir / f'{prefix}-{now:%Y%m%d-%H%M%S}.zip'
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
    'entry_only': entry_only,
    'css': json.loads((root / 'public/build/manifest.json').read_text(encoding='utf-8'))['resources/css/app.css']['file'],
}
report_dir = root / ('storage/app/private/project-context/entry-20261128' if entry_only else 'storage/app/private/project-context/mobile-20261127')
report_dir.mkdir(parents=True, exist_ok=True)
(report_dir / 'release-report.json').write_text(json.dumps(report, indent=2), encoding='utf-8')
print(json.dumps(report, indent=2))
