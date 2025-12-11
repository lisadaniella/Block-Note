#!/usr/bin/env powershell

# Minimal integration test (ASCII only) : login -> contacts -> create note -> share -> list
$apiUrl = 'http://127.0.0.1:8000/api'
$creds = @{ email = 'test@example.com'; password = 'password' }
$headers = @{ 'Content-Type' = 'application/json' }

try {
    $login = Invoke-RestMethod -Uri ($apiUrl + '/login') -Method Post -Body ($creds | ConvertTo-Json) -Headers $headers -ErrorAction Stop
    $token = $login.token
    Write-Host 'Token obtained' -ForegroundColor Green

    $auth = @{ 'Content-Type' = 'application/json'; 'Authorization' = ('Bearer ' + $token) }

    $contacts = (Invoke-RestMethod -Uri ($apiUrl + '/contacts') -Method Get -Headers $auth -ErrorAction Stop).data
    Write-Host 'Contacts count:' $contacts.Count

    $noteResp = Invoke-RestMethod -Uri ($apiUrl + '/notes') -Method Post -Body (ConvertTo-Json @{ titre = 'Note test'; contenu = 'test share'; publique = 1 }) -Headers $auth -ErrorAction Stop
    $noteId = $noteResp.data.id
    Write-Host 'Note created id:' $noteId

    foreach ($c in $contacts) {
        try {
            Invoke-RestMethod -Uri ($apiUrl + '/partages') -Method Post -Body (ConvertTo-Json @{ note_id = $noteId; user_id = $c.id }) -Headers $auth -ErrorAction Stop
            Write-Host 'Shared with' $c.id
        } catch {
            Write-Host 'Share error with' $c.id ':' $_.Exception.Message
        }
    }

    $parts = (Invoke-RestMethod -Uri ($apiUrl + '/partages') -Method Get -Headers $auth -ErrorAction Stop).data
    Write-Host 'Partages count:' $parts.Count
    Write-Host 'Partages raw JSON:'
    Write-Host ($parts | ConvertTo-Json -Depth 5)
} catch {
    Write-Host 'Error:' $_.Exception.Message -ForegroundColor Red
    exit 1
}
