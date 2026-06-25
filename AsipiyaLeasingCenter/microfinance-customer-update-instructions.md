# Customer Update — API Integration Instructions

How to update a customer from a subsystem (Microfinance / Leasing) through Account Center.

---

## Flow Summary

```
Step 1: Check if approval process exists
         │
         ├── YES → Step 2A: Submit approval request
         │
         └── NO  → Step 2B: Direct update
```

---

## Step 1 — Check Approval Process

Check if an approval process is configured for `CUSTOMER DETAILS UPDATE`.

### Endpoint

```
GET /api/approval/check-approval-process
```

### Query Parameters

| Parameter         | Type   | Required | Description                        |
|-------------------|--------|----------|------------------------------------|
| `companyId`       | number | ✅       | Company ID                         |
| `approvalName`    | string | ✅       | Must be `CUSTOMER DETAILS UPDATE`  |
| `asipiyaSoftware` | string | ✅       | `microfinance` or `leasing`        |

### Example Request

```
GET /api/approval/check-approval-process?companyId=1&approvalName=CUSTOMER DETAILS UPDATE&asipiyaSoftware=microfinance
```

### Response — Approval EXISTS

```json
{
  "success": true,
  "approvalProcess": {
    "idApproval_Procces_Map": 5,
    "companyId": 1,
    "Asipiya_Software": "microfinance",
    "Approval_Name": "CUSTOMER DETAILS UPDATE",
    "Approval_Path_Type": "Ordered"
  }
}
```

→ **Go to Step 2A**

### Response — No Approval

```json
{
  "success": true,
  "approvalProcess": null
}
```

→ **Go to Step 2B**

### How to Check

```javascript
if (response.success && response.approvalProcess) {
  // Approval process exists → Go to Step 2A
} else {
  // No approval → Go to Step 2B
}
```

---

## Step 2A — Submit Approval Request (When Approval Exists)

Submit the customer update data for approval. The update will NOT happen immediately — it will be processed after all approval levels are approved.

### Endpoint

```
POST /api/approval/submit-approval-request
```

### Headers

```
Authorization: Bearer <accessToken>
```

### Request Body

```json
{
  "companyId": 1,
  "branchId": 2,
  "userId": 10,
  "asipiyaSoftware": "microfinance",
  "approvalName": "CUSTOMER DETAILS UPDATE",
  "description": "Customer update for Account Center ID: 42",
  "data": {
    "customerId": 42,
    "companyId": 1,
    "branchId": 2,
    "userId": 10,
    "asipiyaSoftware": "microfinance",
    "First_Name": "John",
    "Last_Name": "Doe",
    "oldNic": "901234567V",
    "newNic": "199012345678",
    "Contact_No": "0771234567",
    "customerDocuments": [],
    "customerOccupations": [],
    "customerFamily": [],
    "customerBankAccounts": []
  }
}
```

> **Important:** `data.customerId` must be the **Account Center customer ID** (`idCompany_Customer`), NOT the local subsystem ID.

### Success Response

```json
{
  "success": true,
  "message": "Approval request submitted successfully",
  "approvalRequestId": 123
}
```

### What to Return to Frontend

```json
{
  "success": true,
  "message": "Customer update pending approval"
}
```

---

## Step 2B — Direct Update (When No Approval Exists)

Update the customer directly in Account Center.

### Endpoint

```
PUT /api/customer/update-customer/:accountCenterCusId
```

### Query Parameters

| Parameter         | Type   | Required | Description                 |
|-------------------|--------|----------|-----------------------------|
| `asipiyaSoftware` | string | ✅       | `microfinance` or `leasing` |
| `companyId`       | string | ✅       | Company ID                  |

### Headers

```
Authorization: Bearer <accessToken>
```

### Request Body

```json
{
  "customerData": {
    "First_Name": "John",
    "Last_Name": "Doe",
    "oldNic": "901234567V",
    "newNic": "199012345678",
    "Contact_No": "0771234567",
    "customerDocuments": [
      {
        "name": "NIC Copy",
        "type": "image",
        "file": "data:image/png;base64,..."
      }
    ],
    "customerOccupations": [
      {
        "Type": "Employed",
        "Designation": "Manager",
        "Monthly_Salary_Income": 50000
      }
    ],
    "customerFamily": [
      {
        "Relative_Customer_Id": 15,
        "Relation": "Spouse"
      }
    ],
    "customerBankAccounts": [
      {
        "Bank": "BOC",
        "Account_Number": "123456789",
        "Branch": "Colombo",
        "Status": "Active"
      }
    ]
  }
}
```

### Example Request

```
PUT /api/customer/update-customer/42?asipiyaSoftware=microfinance&companyId=1
```

### Success Response

```json
{
  "success": true,
  "message": "Customer updated successfully"
}
```

---

## Step 3 — Receive Post-Approval Callback (Only for Step 2A)

When the approval request is fully approved, Account Center will call your subsystem's callback endpoint to notify you. You must create this endpoint in your system.

### Endpoint You Must Create

```
POST /api/customer/customer-updated-after-approval
```

### Request Body (Sent by Account Center)

```json
{
  "accountCenterCusId": 42,
  "systemCustomerId": 7,
  "data": {
    "First_Name": "John",
    "Last_Name": "Doe",
    "..."
  }
}
```

### Expected Response (Your System Must Return)

```json
{
  "success": true,
  "message": "Customer update acknowledged by Microfinance"
}
```

> Account Center logs the update based on your response. Return `{ "success": true }` to confirm.

---

## Important Notes

- `asipiyaSoftware` must be **lowercase**: `"microfinance"` or `"leasing"`
- `customerId` in `data` = Account Center's `idCompany_Customer`, not your local ID
- The callback endpoint (Step 3) is called **server-to-server** by Account Center, not from the browser
- All requests require a valid `accessToken` in the `Authorization` header
