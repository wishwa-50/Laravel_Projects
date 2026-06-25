$content = Get-Content resources\views\pages\leads\newleadcreate.blade.php
$modalHeader = @"
<div class="modal fade" id="editLeadModal" tabindex="-1" aria-hidden="true">
<div class="modal-dialog modal-xl">
<div class="modal-content">
<div class="modal-header border-0 pb-0 shadow-sm mb-3 pt-3 px-4">
<h5 class="modal-title fw-bold">Edit Lead Info</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body bg-light position-relative px-4 px-md-5">
"@

$modalFooter = @"
</div>
<div class="modal-footer border-0">
<button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
<button type="submit" form="customer-form" class="btn btn-primary-common rounded-pill px-4 fw-bold shadow-sm"><i class="bi bi-check-lg me-1"></i> Update Record</button>
</div>
</div>
</div>
</div>
"@

$part1 = $content[224..888]
$part2 = $content[914..979]
$finalList = New-Object System.Collections.ArrayList
$null = $finalList.Add($modalHeader)
foreach ($line in $part1) { $null = $finalList.Add($line) }
$null = $finalList.Add('</div>')
foreach ($line in $part2) { $null = $finalList.Add($line) }
$null = $finalList.Add($modalFooter)

Set-Content -Path resources\views\pages\leads\edit_lead_modal.blade.php -Value $finalList
