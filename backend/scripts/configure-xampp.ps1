$ErrorActionPreference = 'Stop'
$confPath = 'D:\xampp1\apache\conf\httpd.conf'
$aliasPath = 'D:\xampp1\apache\conf\extra\httpd-ltwb3.conf'
$aliasText = @'
# BT3: specific static aliases precede the PHP application alias.
Alias /LTWB3/ui "D:/LTWB3/frontend"
Alias /LTWB3/assets "D:/LTWB3/frontend/assets"
Alias /LTWB3 "D:/LTWB3/backend/public"

<Directory "D:/LTWB3/frontend">
    Options -Indexes
    AllowOverride None
    Require local
</Directory>

<Directory "D:/LTWB3/backend/public">
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require local
    DirectoryIndex index.php
</Directory>
'@
[System.IO.File]::WriteAllText($aliasPath, $aliasText, [System.Text.UTF8Encoding]::new($false))
$confText = [System.IO.File]::ReadAllText($confPath)
if ($confText -notmatch '(?m)^\s*Include\s+"?conf/extra/httpd-ltwb3\.conf"?\s*$') {
    $backupPath = $confPath + '.bt3-backup-' + (Get-Date -Format 'yyyyMMddHHmmss')
    Copy-Item -LiteralPath $confPath -Destination $backupPath
    $addition = [Environment]::NewLine + '# BT3 local application' + [Environment]::NewLine + 'Include "conf/extra/httpd-ltwb3.conf"' + [Environment]::NewLine
    [System.IO.File]::AppendAllText($confPath, $addition, [System.Text.UTF8Encoding]::new($false))
}
& 'D:\xampp1\apache\bin\httpd.exe' -t
if ($LASTEXITCODE -ne 0) { throw 'Apache configuration validation failed.' }
Write-Output 'Configured /LTWB3 -> D:/LTWB3/backend/public. Existing DocumentRoot preserved.'
