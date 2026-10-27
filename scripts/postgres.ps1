param(
    [ValidateSet('init', 'start', 'stop', 'restart', 'status', 'psql')]
    [string]$Action = 'start'
)

$ErrorActionPreference = 'Stop'

# ---------------------------------------------------------------------------
# Project-local PostgreSQL cluster
# ---------------------------------------------------------------------------
# The project runs its own PostgreSQL 15 cluster so it does not depend on a
# global installation or on the local postgres superuser password.
#
#   database : ssyork
#   user     : ssyork
#   password : ssyork_dev
#   port     : 5433
#   data dir : <project>/.pgdata
# ---------------------------------------------------------------------------

$ProjectRoot = Split-Path -Parent $PSScriptRoot
$PgBin       = 'C:\Program Files\PostgreSQL\15\bin'
$DataDir     = Join-Path $ProjectRoot '.pgdata'
$LogFile     = Join-Path $DataDir 'server.log'
$Port        = 5433
$DbName      = 'ssyork'
$DbUser      = 'ssyork'
$DbPassword  = 'ssyork_dev'

if (-not (Test-Path (Join-Path $PgBin 'pg_ctl.exe'))) {
    throw "PostgreSQL 15 binaries were not found at '$PgBin'. Install PostgreSQL 15 or update `$PgBin in this script."
}

function Test-Running {
    if (-not (Test-Path (Join-Path $DataDir 'postmaster.pid'))) { return $false }
    & (Join-Path $PgBin 'pg_ctl.exe') status -D $DataDir *> $null
    return ($LASTEXITCODE -eq 0)
}

switch ($Action) {
    'init' {
        if (Test-Path (Join-Path $DataDir 'PG_VERSION')) {
            Write-Host "Cluster already initialized at $DataDir"
            break
        }

        $passwordFile = Join-Path $env:TEMP 'ssyork-pg-password.txt'
        Set-Content -Path $passwordFile -Value $DbPassword -NoNewline
        try {
            & (Join-Path $PgBin 'initdb.exe') `
                -D $DataDir `
                -U $DbUser `
                --pwfile=$passwordFile `
                --auth-local=scram-sha-256 `
                --auth-host=scram-sha-256 `
                --encoding=UTF8 `
                --locale=C
        }
        finally {
            Remove-Item $passwordFile -ErrorAction SilentlyContinue
        }

        Add-Content -Path (Join-Path $DataDir 'postgresql.conf') -Value @"

# --- SSyorkApp local development overrides ---
listen_addresses = '127.0.0.1'
port = $Port
"@
        Write-Host "Cluster initialized at $DataDir"
        Write-Host "Start it with: powershell -ExecutionPolicy Bypass -File scripts/postgres.ps1 start"
    }

    'start' {
        if (-not (Test-Running)) {
            & (Join-Path $PgBin 'pg_ctl.exe') start -D $DataDir -l $LogFile -w
            if ($LASTEXITCODE -ne 0) { throw "PostgreSQL failed to start. See $LogFile" }
        }
        else {
            Write-Host "PostgreSQL is already running on port $Port"
        }

        $env:PGPASSWORD = $DbPassword
        $exists = (& (Join-Path $PgBin 'psql.exe') -h 127.0.0.1 -p $Port -U $DbUser -d postgres -tAc "SELECT 1 FROM pg_database WHERE datname='$DbName'" 2>$null) -join ''
        if ($exists.Trim() -ne '1') {
            & (Join-Path $PgBin 'createdb.exe') -h 127.0.0.1 -p $Port -U $DbUser $DbName
            Write-Host "Database '$DbName' created"
        }

        Write-Host "PostgreSQL is running on 127.0.0.1:$Port (database: $DbName, user: $DbUser)"
    }

    'stop' {
        if (-not (Test-Running)) {
            Write-Host 'PostgreSQL is not running'
            break
        }
        & (Join-Path $PgBin 'pg_ctl.exe') stop -D $DataDir -m fast -w
    }

    'restart' {
        & $PSCommandPath stop
        & $PSCommandPath start
    }

    'status' {
        if (Test-Running) {
            Write-Host "PostgreSQL is running on 127.0.0.1:$Port"
            & (Join-Path $PgBin 'pg_ctl.exe') status -D $DataDir
        }
        else {
            Write-Host 'PostgreSQL is not running'
        }
    }

    'psql' {
        $env:PGPASSWORD = $DbPassword
        & (Join-Path $PgBin 'psql.exe') -h 127.0.0.1 -p $Port -U $DbUser -d $DbName
    }
}
