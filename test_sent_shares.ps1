$api='http://127.0.0.1:8000/api'
$creds = @{ email='test@example.com'; password='password' }
$headers = @{ 'Content-Type'='application/json' }
try {
    $login = Invoke-RestMethod -Uri ($api + '/login') -Method Post -Body ($creds | ConvertTo-Json) -Headers $headers -ErrorAction Stop
    $token = $login.token
    $auth = @{ 'Content-Type'='application/json'; 'Authorization' = ('Bearer ' + $token) }

    Write-Host "=== Sent Shares ===" -ForegroundColor Cyan
    $sentResp = Invoke-RestMethod -Uri ($api + '/partages/sent') -Method Get -Headers $auth -ErrorAction Stop
    $sent = $sentResp.data
    Write-Host "Sent count: $($sent.Count)"
    if ($sent.Count -gt 0) {
        foreach ($s in $sent) {
            Write-Host "  Note: $($s.note_titre) | Dest: $($s.destinataire.name) | ID: $($s.partage_id)"
        }
    }

    Write-Host "`n=== All Partages ===" -ForegroundColor Yellow
    $allResp = Invoke-RestMethod -Uri ($api + '/partages') -Method Get -Headers $auth -ErrorAction Stop
    $all = $allResp.data
    Write-Host "All partages count: $($all.Count)"
    if ($all.Count -gt 0) {
        foreach ($p in $all) {
            Write-Host "  Note ID: $($p.note_id) | Utilisateur ID: $($p.utilisateur_id)"
        }
    }
} catch {
    Write-Host 'Error:' $_.Exception.Message -ForegroundColor Red
}
