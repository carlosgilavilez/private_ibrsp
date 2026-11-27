param([switch]$Apply)
$ErrorActionPreference = 'Stop'
$projectRoot = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '..'))
$archiveRoot = Join-Path $projectRoot 'storage/app/private/project-archive'
$plans = @()
foreach ($sourceItem in (Get-ChildItem -LiteralPath $projectRoot -File | Where-Object { $_.Extension -in @('.docx','.rtf','.csv','.zip') })) {
    $plans += [pscustomobject]@{ Source=$sourceItem.FullName; Target=(Join-Path $archiveRoot ('sources/' + $sourceItem.Name)) }
}
foreach ($sourceItem in (Get-ChildItem -LiteralPath $projectRoot -Directory | Where-Object { $_.Name -like 'DIRETÓRIO*' -or $_.Name -eq 'Maqueta' })) {
    $plans += [pscustomobject]@{ Source=$sourceItem.FullName; Target=(Join-Path $archiveRoot ('sources/' + $sourceItem.Name)) }
}
$legacyPaths = @('2024_08_08_000000_add_new_fields_and_soft_deletes_to_users_table.php','rescate_db.php','routes/MembroController.php','resources/views/membros/2024_05_21_123456_add_softdeletes_to_users_table.php','app/Http/Controllers/pt_BR.json','app/Http/Controllers/json.json')
$legacyPaths += @(Get-ChildItem -LiteralPath (Join-Path $projectRoot 'app/Models') -File | Where-Object { $_.Name -match '^(\d{4}_|YYYY_)' } | ForEach-Object { 'app/Models/' + $_.Name })
foreach ($relativePath in $legacyPaths) {
    $sourcePath = Join-Path $projectRoot $relativePath
    if (Test-Path -LiteralPath $sourcePath) { $plans += [pscustomobject]@{ Source=$sourcePath; Target=(Join-Path $archiveRoot ('legacy-code/' + $relativePath)) } }
}
foreach ($plan in $plans) {
    $resolvedSource = [IO.Path]::GetFullPath((Resolve-Path -LiteralPath $plan.Source).Path)
    $resolvedTarget = [IO.Path]::GetFullPath($plan.Target)
    if (!$resolvedSource.StartsWith($projectRoot + [IO.Path]::DirectorySeparatorChar, [StringComparison]::OrdinalIgnoreCase) -or !$resolvedTarget.StartsWith($archiveRoot + [IO.Path]::DirectorySeparatorChar, [StringComparison]::OrdinalIgnoreCase)) { throw 'Path outside project; stopped.' }
    if (Test-Path -LiteralPath $resolvedTarget) { throw 'Archive destination already exists; stopped to preserve it.' }
}
Write-Output ('Items to preserve in private archive: ' + $plans.Count)
if (!$Apply) { Write-Output 'Preview only. Use -Apply to move within this workspace.'; exit 0 }
New-Item -ItemType Directory -Path $archiveRoot -Force | Out-Null
$manifest = @()
foreach ($plan in $plans) {
    $sourceInfo = Get-Item -LiteralPath $plan.Source
    $sourceFiles = if ($sourceInfo.PSIsContainer) { @(Get-ChildItem -LiteralPath $plan.Source -Recurse -File) } else { @($sourceInfo) }
    $hashes = @($sourceFiles | ForEach-Object { [pscustomobject]@{ Path=$_.FullName.Substring($projectRoot.Length+1); SHA256=(Get-FileHash -LiteralPath $_.FullName -Algorithm SHA256).Hash } })
    New-Item -ItemType Directory -Path (Split-Path -Parent $plan.Target) -Force | Out-Null
    Move-Item -LiteralPath $plan.Source -Destination $plan.Target
    $manifest += [pscustomobject]@{ Source=$plan.Source; Target=$plan.Target; Files=$hashes }
}
$manifest | ConvertTo-Json -Depth 7 | Set-Content -LiteralPath (Join-Path $archiveRoot ('manifest-' + (Get-Date -Format 'yyyyMMdd-HHmmss') + '.json')) -Encoding utf8
Write-Output ('Preserved and moved: ' + $manifest.Count + '. Manifest with SHA256 saved privately.')
