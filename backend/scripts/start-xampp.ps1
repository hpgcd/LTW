$ErrorActionPreference = 'Stop'
function Test-LocalPort([int] $Port) {
    $client = [System.Net.Sockets.TcpClient]::new()
    try { $client.Connect('127.0.0.1', $Port); return $true } catch { return $false } finally { $client.Dispose() }
}
if (-not (Test-LocalPort 3306)) {
    Start-Process -FilePath 'D:\xampp1\mysql\bin\mysqld.exe' -ArgumentList '--defaults-file=D:\xampp1\mysql\bin\my.ini' -WorkingDirectory 'D:\xampp1\mysql\bin' -WindowStyle Hidden
    Start-Sleep -Seconds 3
}
if (-not (Test-LocalPort 80)) {
    Start-Process -FilePath 'D:\xampp1\apache\bin\httpd.exe' -WorkingDirectory 'D:\xampp1\apache\bin' -WindowStyle Hidden
    Start-Sleep -Seconds 2
}
Write-Output 'XAMPP Apache and MariaDB startup requested.'
