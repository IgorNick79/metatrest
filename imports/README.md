# Projects import

Source: client PDF, 6 projects. Figma source file was inaccessible.

From repository root (PHP 8.3 with mysqli and mbstring):

```sh
php scripts/deploy_projects.php --dry-run
php scripts/deploy_projects.php --apply
```

Default is dry-run. Review the target server's plan before applying.
Resources are matched by exact alias, TVs by name. Ambiguous aliases stop import.
Existing primary aliases: hyundai-via-rus, new-holland, marine-structures.
Parent alias: all-projects. Template is resolved from hyundai-via-rus.
The other aliases are ldm-etalon, road-signs, reconstruction.
Missing first-three projects or required TVs stop import without writing.
IDs in the plan belong only to the current database, never the source environment.

Apply publishes six projects under all-projects, restores/moves existing road-signs
and reconstruction from their former container, and assigns menuindex 10 through 60.
Existing texts are preserved. New project text/location comes from the manifest.
Dates have month precision; day 01 is a storage convention, not a source claim.
KAD end date is unknown: existing end date is preserved, absent value stays absent.
The current frontend interprets an absent end date as ongoing; verify this wording.
Cover defaults to the first source photo. object_image and object_large_image are set.
SimpleGallery source photos become active in manifest order. Previous gallery records
are retained inactive. Repeat apply reuses imported records and creates no duplicates.
Manual gallery/cover edits after import will be overridden on the next apply.

Backups of site_content, TV values, TV template bindings and sg_images are saved in
backups/projects-import-* before writing. CMS cache is refreshed after apply.
Backups contain environment data: do not commit them. Nontransactional tables may
require manual recovery from snapshots if a database failure interrupts the import.

The earlier scripts/import_projects.php remains an initial read-only preview;
use deploy_projects.php for the current preview and deployment.
projects-dry-run.local.json is a local diagnostic, not deployment input.
