#!/usr/bin/env pwsh

Write-Host "=== Test Soft Delete et Corbeille ===" -ForegroundColor Yellow

# 1. Login
Write-Host "`n1. Connexion..." -ForegroundColor Cyan
$login = Invoke-RestMethod 'http://127.0.0.1:8000/api/login' -Method Post -Body @{
    email = 'test@example.com'
    password = 'password'
}
$token = $login.token
Write-Host "Token obtenu" -ForegroundColor Green

# 2. Creer une note
Write-Host "`n2. Creation d'une note..." -ForegroundColor Cyan
$noteResponse = Invoke-RestMethod 'http://127.0.0.1:8000/api/notes' `
  -Method Post `
  -Headers @{ Authorization = "Bearer $token" } `
  -Body @{ titre = "Test Corbeille"; contenu = "Cette note sera supprimee" }
$noteId = $noteResponse.data.id
Write-Host "Note creee (ID: $noteId)" -ForegroundColor Green

# 3. Verifier dashboard avant suppression
Write-Host "`n3. Verification dashboard (avant suppression)..." -ForegroundColor Cyan
$dashBefore = Invoke-RestMethod 'http://127.0.0.1:8000/api/dashboard' `
  -Headers @{ Authorization = "Bearer $token" } `
  -Method Get
$notesCountBefore = $dashBefore.stats.notes
Write-Host "Nombre de notes: $notesCountBefore" -ForegroundColor Green

# 4. Supprimer la note (soft delete)
Write-Host "`n4. Suppression de la note (soft delete)..." -ForegroundColor Cyan
$delResponse = Invoke-RestMethod "http://127.0.0.1:8000/api/notes/$noteId" `
  -Method Delete `
  -Headers @{ Authorization = "Bearer $token" }
Write-Host "Reponse: $($delResponse.message)" -ForegroundColor Green

# 5. Verifier qu'elle disparait du dashboard
Write-Host "`n5. Verification dashboard (apres suppression)..." -ForegroundColor Cyan
$dashAfter = Invoke-RestMethod 'http://127.0.0.1:8000/api/dashboard' `
  -Headers @{ Authorization = "Bearer $token" } `
  -Method Get
$notesCountAfter = $dashAfter.stats.notes
Write-Host "Nombre de notes: $notesCountAfter (avant: $notesCountBefore)" -ForegroundColor Green

# 6. Verifier corbeille
Write-Host "`n6. Verification de la corbeille..." -ForegroundColor Cyan
$trash = Invoke-RestMethod 'http://127.0.0.1:8000/api/trash' `
  -Headers @{ Authorization = "Bearer $token" } `
  -Method Get
$trashedCount = @($trash.data).Count
Write-Host "Notes en corbeille: $trashedCount" -ForegroundColor Green
$trashed = $trash.data | Where-Object { $_.id -eq $noteId }
if ($trashed) {
  Write-Host "Note trouvee en corbeille OK" -ForegroundColor Green
}

# 7. Restaurer la note
Write-Host "`n7. Restauration de la note..." -ForegroundColor Cyan
$restoreResponse = Invoke-RestMethod "http://127.0.0.1:8000/api/notes/$noteId/restore" `
  -Method Post `
  -Headers @{ Authorization = "Bearer $token" }
Write-Host "Reponse: $($restoreResponse.message)" -ForegroundColor Green

# 8. Verifier dashboard apres restauration
Write-Host "`n8. Verification dashboard (apres restauration)..." -ForegroundColor Cyan
$dashRestored = Invoke-RestMethod 'http://127.0.0.1:8000/api/dashboard' `
  -Headers @{ Authorization = "Bearer $token" } `
  -Method Get
$notesCountRestored = $dashRestored.stats.notes
Write-Host "Nombre de notes: $notesCountRestored" -ForegroundColor Green

Write-Host "`nTEST COMPLET" -ForegroundColor Green
