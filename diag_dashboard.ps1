try {
  $login = Invoke-RestMethod -Uri 'http://127.0.0.1:8000/api/login' -Method POST -Body (ConvertTo-Json @{email='test@example.com'; password='password'}) -ContentType 'application/json' -ErrorAction Stop
} catch {
  Write-Host "LOGIN FAILED:" $_.Exception.Message
  exit 1
}
$token = $login.token
Write-Host "Token: $token"
try {
  $dash = Invoke-RestMethod -Uri 'http://127.0.0.1:8000/api/dashboard' -Method GET -Headers @{ Authorization = "Bearer $token" } -ErrorAction Stop
  $dash | ConvertTo-Json -Depth 6 | Out-File -FilePath 'C:\Users\a\Block-note\dashboard_output.json' -Encoding utf8
  Write-Host "WROTE dashboard_output.json"
} catch {
  Write-Host "DASHBOARD FAILED:" $_.Exception.Message
  exit 1
}
