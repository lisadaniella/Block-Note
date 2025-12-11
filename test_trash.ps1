#!/usr/bin/env pwsh

Write-Host "=== Test Soft Delete et Corbeille ==="

# 1. Login
Write-Host "1. Connexion..."
$login = Invoke-RestMethod 'http://127.0.0.1:8000/api/login' -Method Post -Body @{
    email = 'test@example.com'
    password = 'password'
}
$token = $login.token
Write-Host "Token obtenu: $($token.Substring(0, 20))..."

# 2. Créer une note
Write-Host "`n2. Création d'une note..."
$noteResponse = Invoke-RestMethod 'http://127.0.0.1:8000/api/notes' `
  -Method Post `
  -Headers @{ Authorization = "Bearer $token" } `
  -Body @{ titre = "Test Corbeille"; contenu = "Cette note sera supprimée" }
$noteId = $noteResponse.data.id
Write-Host "Note créée (ID: $noteId)"

# 3. Vérifier qu'elle est dans le dashboard
Write-Host "`n3. Vérifier dashboard (avant suppression)..."
$dashBefore = Invoke-RestMethod 'http://127.0.0.1:8000/api/dashboard' `
  -Headers @{ Authorization = "Bearer $token" } `
  -Method Get
$notesCountBefore = $dashBefore.stats.notes
Write-Host "Nombre de notes: $notesCountBefore"

# 4. Supprimer la note (soft delete)
Write-Host "`n4. Suppression de la note (soft delete)..."
$delResponse = Invoke-RestMethod "http://127.0.0.1:8000/api/notes/$noteId" `
  -Method Delete `
  -Headers @{ Authorization = "Bearer $token" }
Write-Host "Réponse: $($delResponse.message)"

# 5. Vérifier qu'elle disparaît du dashboard
Write-Host "`n5. Vérifier dashboard (après suppression)..."
$dashAfter = Invoke-RestMethod 'http://127.0.0.1:8000/api/dashboard' `
  -Headers @{ Authorization = "Bearer $token" } `
  -Method Get
$notesCountAfter = $dashAfter.stats.notes
Write-Host "Nombre de notes: $notesCountAfter (avant: $notesCountBefore)"
if ($notesCountAfter -lt $notesCountBefore) {
    Write-Host "✓ Note supprimée du dashboard" -ForegroundColor Green
}

# 6. Vérifier qu'elle est en corbeille
Write-Host "`n6. Vérifier la corbeille..."
$trash = Invoke-RestMethod 'http://127.0.0.1:8000/api/trash' `
  -Headers @{ Authorization = "Bearer $token" } `
  -Method Get
$trashedCount = $trash.data.Count
Write-Host "Notes en corbeille: $trashedCount"
$trashed = $trash.data | Where-Object { $_.id -eq $noteId }
if ($trashed) {
    Write-Host "✓ Note trouvée en corbeille (deleted_at: $($trashed.deleted_at))" -ForegroundColor Green
} else {
    Write-Host "✗ Note NOT trouvée en corbeille" -ForegroundColor Red
}

# 7. Restaurer la note
Write-Host "`n7. Restauration de la note..."
$restoreResponse = Invoke-RestMethod "http://127.0.0.1:8000/api/notes/$noteId/restore" `
  -Method Post `
  -Headers @{ Authorization = "Bearer $token" }
Write-Host "Réponse: $($restoreResponse.message)"

# 8. Vérifier qu'elle est de nouveau dans le dashboard
Write-Host "`n8. Vérifier dashboard (après restauration)..."
$dashRestored = Invoke-RestMethod 'http://127.0.0.1:8000/api/dashboard' `
  -Headers @{ Authorization = "Bearer $token" } `
  -Method Get
$notesCountRestored = $dashRestored.stats.notes
Write-Host "Nombre de notes: $notesCountRestored"
if ($notesCountRestored -gt $notesCountAfter) {
    Write-Host "✓ Note restaurée au dashboard" -ForegroundColor Green
}

Write-Host "`n✓ TEST COMPLET" -ForegroundColor Green

Write-Host "`n✓ TEST COMPLET" -ForegroundColor Green
