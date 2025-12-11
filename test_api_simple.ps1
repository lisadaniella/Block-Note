# Test d'API complet
Write-Host "=== Test API Notes ===" -ForegroundColor Cyan

# Etape 1: Login
Write-Host "`n1. Connexion..." -ForegroundColor Green
$loginBody = @{email="test@example.com"; password="password"} | ConvertTo-Json
try {
    $loginResp = Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/login" -Method POST -Headers @{"Content-Type"="application/json"} -Body $loginBody -ErrorAction Stop
    $loginJson = $loginResp.Content | ConvertFrom-Json
    $token = $loginJson.token
    Write-Host "Token obtenu" -ForegroundColor Green
} catch {
    Write-Host "Erreur login: $_" -ForegroundColor Red
    exit
}

# Etape 2: Creer une note
Write-Host "`n2. Creation de note..." -ForegroundColor Green
$noteBody = @{titre="Test note API"; contenu="Contenu de test depuis API"} | ConvertTo-Json
try {
    $noteResp = Invoke-WebRequest -Uri "http://127.0.0.1:8000/api/notes" -Method POST -Headers @{"Authorization"="Bearer $token"; "Content-Type"="application/json"} -Body $noteBody -ErrorAction Stop
    Write-Host "Status: $($noteResp.StatusCode)"
    $noteJson = $noteResp.Content | ConvertFrom-Json
    if ($noteJson.success) {
        Write-Host "Note cree (ID: $($noteJson.data.id))" -ForegroundColor Green
    } else {
        Write-Host "Erreur creation:" -ForegroundColor Red
        Write-Host $noteResp.Content
    }
} catch {
    Write-Host "Erreur: $_" -ForegroundColor Red
}

Write-Host "`nTEST COMPLETE" -ForegroundColor Green
