param([Parameter(Mandatory=$true)][string]$Destination)
$ErrorActionPreference = 'Stop'
$workspaceRoot = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '..'))
$skillRoot = [IO.Path]::GetFullPath($Destination)
$names = @('ibrsp-proyecto','ibrsp-operacion','ibrsp-actualizar','ibrsp-estilos')
New-Item -ItemType Directory -Path $skillRoot -Force | Out-Null
foreach ($name in $names) {
    $source = Join-Path $workspaceRoot ('skills/' + $name)
    $target = [IO.Path]::GetFullPath((Join-Path $skillRoot $name))
    if (!(Test-Path -LiteralPath (Join-Path $source 'SKILL.md')) -or !(Split-Path -Leaf $target).Equals($name)) { throw 'Invalid skill path.' }
    New-Item -ItemType Directory -Path $target -Force | Out-Null
    Copy-Item -LiteralPath (Join-Path $source 'SKILL.md') -Destination (Join-Path $target 'SKILL.md') -Force
    if (Test-Path -LiteralPath (Join-Path $source 'agents')) { Copy-Item -LiteralPath (Join-Path $source 'agents') -Destination $target -Recurse -Force }
    if ((Get-FileHash -LiteralPath (Join-Path $source 'SKILL.md')).Hash -ne (Get-FileHash -LiteralPath (Join-Path $target 'SKILL.md')).Hash) { throw 'Skill synchronization failed.' }
    Write-Output ('Installed and verified: ' + $name)
}
