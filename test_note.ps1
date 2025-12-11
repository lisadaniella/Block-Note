# Test simple de création de note

Write-Host "=== Étape 1: Login ===" -ForegroundColor Green

$loginResp = curl.exe -s -X POST "http://127.0.0.1:8000/api/login" `
  -H "Content-Type: application/json" `
  -d '{"email":"test@example.com","password":"password"}'

Write-Host $loginResp

$loginJson = $loginResp | ConvertFrom-Json
$token = $loginJson.token
Write-Host "Token obtenu: $token" -ForegroundColor Green

Write-Host "`n=== Étape 2: Créer une note ===" -ForegroundColor Green

$noteResp = curl.exe -s -X POST "http://127.0.0.1:8000/api/notes" `
  -H "Authorization: Bearer $token" `
  -H "Content-Type: application/json" `
  -H "Accept: application/json" `
  -d '{"titre":"Test note","contenu":"Contenu de test"}'

Write-Host $noteResp

Write-Host "`n=== Étape 3: Vérifier les notes ===" -ForegroundColor Green

$listResp = curl.exe -s -X GET "http://127.0.0.1:8000/api/notes" `
  -H "Authorization: Bearer $token" `
  -H "Accept: application/json"

Write-Host $listResp | ConvertFrom-Json | ConvertTo-Json
