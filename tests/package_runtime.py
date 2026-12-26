"""Test runtime packaging against an isolated Git repository; no site or DB changes."""
import argparse
import json
import shutil
import subprocess
import tarfile
import tempfile
from pathlib import Path

parser = argparse.ArgumentParser()
parser.add_argument('--php', default='php')
args = parser.parse_args()
source = Path(__file__).resolve().parents[1]
with tempfile.TemporaryDirectory(prefix='metatrest-runtime-test-') as temporary:
    root = Path(temporary)
    (root / 'scripts').mkdir()
    shutil.copyfile(source / 'scripts/package_runtime.php', root / 'scripts/package_runtime.php')
    subprocess.run(['git', '-C', str(root), 'init', '--quiet'], check=True)
    (root / '.gitignore').write_text('/public/manager/\n/public/assets/images/\n/public/vendor/\n/public/assets/fonts/\n', encoding='utf8')
    tracked = ['public/index.php', 'public/assets/images/tracked.webp']
    included = ['public/manager/index.php', 'public/vendor/autoload.php', 'public/assets/images/new.webp',
                'public/assets/fonts/site.woff2', 'public/assets/files/client guide.pdf',
                'public/assets/modules/clientsettings/config/fields.php']
    excluded = ['public/manager/includes/config.inc.php', 'public/assets/cache/cache.php',
                'public/assets/backup/archive.zip', 'public/assets/export/site.sql.gz',
                'public/assets/files/debug.log', 'public/.env', 'public/auth.json', 'public/.user.ini']
    for relative in tracked + included + excluded:
        path = root / relative
        path.parent.mkdir(parents=True, exist_ok=True)
        path.write_bytes(('Fixture: ' + relative).encode())
    subprocess.run(['git', '-C', str(root), 'add', '-f', '--', *tracked], check=True)
    # A modified tracked file must stay excluded too.
    (root / tracked[0]).write_text('Modified tracked file', encoding='utf8')
    def run(option):
        result = subprocess.run([args.php, str(root / 'scripts/package_runtime.php'), option], cwd=root, capture_output=True, text=True)
        assert result.returncode == 0, result.stdout + result.stderr
        return result.stdout
    run('--dry-run')
    assert not (root / 'backups').exists(), 'Dry run created output'
    run('--apply')
    folder = next((root / 'backups').glob('runtime-transfer-*'))
    manifest = json.loads((folder / 'manifest.json').read_text(encoding='utf8'))
    assert set(manifest['files']) == set(included), manifest
    with tarfile.open(folder / 'metatrest-runtime.tar.gz', 'r:gz') as archive:
        assert set(archive.getnames()) == set(included), archive.getnames()
        for relative in included:
            assert archive.extractfile(relative).read() == (root / relative).read_bytes()
    print('PASS: ignored dependencies/uploads included; tracked and modified tracked files excluded; secrets/cache/dumps excluded; archive paths and bytes verified; dry run read-only.')
