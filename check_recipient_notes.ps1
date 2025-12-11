$api='http://127.0.0.1:8000/api'
$creds = @{ email='randy@gmail.com'; password='password' }
$headers = @{ 'Content-Type'='application/json' }
try {
    $login = Invoke-RestMethod -Uri ($api + '/login') -Method Post -Body ($creds | ConvertTo-Json) -Headers $headers -ErrorAction Stop
    $token = $login.token
    $auth = @{ 'Content-Type'='application/json'; 'Authorization' = ('Bearer ' + $token) }

    $notesResp = Invoke-RestMethod -Uri ($api + '/notes') -Method Get -Headers $auth -ErrorAction Stop
    $notes = $notesResp.data
    Write-Host "Notes count: $($notes.Count)"
    foreach ($n in $notes) {
        Write-Host "- ID:$($n.id) titre:$($n.titre) shared:$($n.shared) shared_by:$($n.shared_by)"
    }
} catch {
    Write-Host 'Error:' $_.Exception.Message -ForegroundColor Red
}
