const fs = require('fs');
const path = 'c:\\laragon\\www\\MicroFinance\\resources\\views\\pages\\leads\\firstVisit.blade.php';
let content = fs.readFileSync(path, 'utf8');

const targetRegex = /\/\/ Populate Bank Accounts\s+if \(lead\.bank_accounts && lead\.bank_accounts\.length > 0\) \{\s+lead\.bank_accounts\.forEach\(\(bank, index\) => \{\s+let hiddenFields = \(bank\.is_external \|\| false\) \? '' : `[\s\S]*?`;\s+let tr = `[\s\S]*?`;\s+\$\('#bank_table tbody'\)\.append\(tr\);\s+\}\);\s+\}/m;

const replacement = `// Populate Bank Accounts
                            if (lead.bank_accounts && lead.bank_accounts.length > 0) {
                                lead.bank_accounts.forEach((bank, index) => {
                                    let hiddenFields = (bank.is_external || false) ? '' : \`
                                        <input type="hidden" name="bank_accounts[\${index}][bank_name]" value="\${bank.bank_name || ''}">
                                        <input type="hidden" name="bank_accounts[\${index}][bank_code]" value="\${bank.bank_code || ''}">
                                        <input type="hidden" name="bank_accounts[\${index}][branch]" value="\${bank.branch || ''}">
                                        <input type="hidden" name="bank_accounts[\${index}][account_name]" value="\${bank.account_name || ''}">
                                        <input type="hidden" name="bank_accounts[\${index}][account_no]" value="\${bank.account_number || ''}">
                                    \`;

                                    let tr = \`
                                        <tr data-index="\${index}">
                                            <td>
                                                <div class="fw-bold small text-dark">\${bank.bank_name || ''}</div>
                                                <div class="text-muted" style="font-size: 0.7rem;">\${bank.account_number || ''} | Branch: \${bank.branch || '-'}</div>
                                                \${hiddenFields}
                                            </td>
                                            <td class="text-end pe-0">
                                                <button type="button" class="btn btn-icon btn-sm btn-light-warning js-edit-bank rounded-circle me-1" data-index="\${index}"><i class="bi bi-pencil-square"></i></button>
                                                <button type="button" class="btn btn-icon btn-sm btn-light-danger rounded-circle" onclick="$(this).closest('tr').remove()"><i class="bi bi-trash"></i></button>
                                            </td>
                                        </tr>
                                    \`;
                                    $('#bank_table tbody').append(tr);
                                });
                            }`;

if (targetRegex.test(content)) {
    fs.writeFileSync(path, content.replace(targetRegex, replacement));
    console.log("Success");
} else {
    console.log("Not found");
}
