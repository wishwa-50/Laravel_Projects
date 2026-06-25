# Subsystem Approval API Reference

Complete API reference for subsystems (Pawning, Microfinance, Leasing) to interact with Account Center's approval system.

---

## Overview

Subsystems can:
1. ✅ **Submit approval requests** - Request approval for operations
2. ✅ **View pending approvals** - See approval requests they can approve
3. ✅ **Approve/reject levels** - Approve or reject approval levels
4. ✅ **Check approval process** - Check if approval is required

All endpoints require JWT authentication via `Authorization: Bearer {token}` header.

---

## API Endpoints

### 1. Check Approval Process

**Check if an approval process exists for a specific operation.**

**Endpoint:** `GET /api/approval/check-approval-process`

**Query Parameters:**
- `companyId`: number (required) - Company ID
- `approvalName`: string (required) - Approval name (e.g., "CUSTOMER CREATION", "LOAN CREATION")
- `asipiyaSoftware`: string (required) - "pawning" | "microfinance" | "leasing"

**Example:**
```
GET /api/approval/check-approval-process?companyId=1&approvalName=CUSTOMER CREATION&asipiyaSoftware=pawning
Headers: Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "hasApprovalProcess": true,
    "approvalProcessId": 5,
    "approvalName": "CUSTOMER CREATION",
    "approvalPathType": "Ordered",
    "approvalLevelType": "Multi-Level"
  }
}
```

**Use Case:** Before creating a customer/loan/expense, check if approval is required.

---

### 2. Submit Approval Request

**Submit a new approval request for an operation.**

**Endpoint:** `POST /api/approval/submit-approval-request`

**Request Body:**
```json
{
  "companyId": 1,  // Optional - uses token's companyId if not provided
  "branchId": 10,
  "userId": 123,  // Optional - uses token's userId if not provided
  "asipiyaSoftware": "pawning",
  "approvalName": "CUSTOMER CREATION",
  "description": "Create customer John Doe",
  "data": {
    // Operation data (customer data, loan data, etc.)
    "firstName": "John",
    "lastName": "Doe",
    // ... other fields
  }
}
```

**Response:**
```json
{
  "success": true,
  "message": "Approval request submitted successfully",
  "approvalRequestId": 123
}
```

**Use Case:** When approval is required, submit the request instead of creating directly.

---

### 3. Get Approval Requests with Approvals

**View approval requests and their approval levels. Filter by source to see only subsystem approvals.**

**Endpoint:** `GET /api/approval/get-approval-requests-with-approvals`

**Query Parameters:**
- `branchId`: number (required, unless isHeadOffice=true)
- `companyId`: number (required)
- `asipiyaSoftware`: string (required) - "pawning" | "microfinance" | "leasing"
- `approvalName`: string (optional) - Filter by approval type
- `source`: string (optional) - **"subsystem"** | "accountcenter" | "all" (default: "accountcenter")
  - Use `source=subsystem` to see only approvals that subsystems can handle
- `isHeadOffice`: string (required) - "true" | "false"
- `statusFilter`: string (optional) - "pending" | "approved" | "rejected"
- `page`: number (optional, default: 1)
- `limit`: number (optional, default: 10)

**Example:**
```
GET /api/approval/get-approval-requests-with-approvals?branchId=10&companyId=1&asipiyaSoftware=pawning&source=subsystem&isHeadOffice=false&statusFilter=pending
Headers: Authorization: Bearer {token}
```

**Response:**
```json
{
  "success": true,
  "approvalRequests": [
    {
      "idapproval_request": 123,
      "Approval_Name": "CUSTOMER CREATION",
      "Status": "0",  // "0" = Pending, "1" = Approved, "2" = Rejected
      "Description": "Create customer John Doe",
      "Date_Time": "2026-01-30 09:00:00",
      "Data": {
        // Original operation data
        "firstName": "John",
        "lastName": "Doe"
      },
      "approvals": [
        {
          "idapproval": 456,  // ← Use this ID to approve
          "Stage_No": 1,
          "Type": "inBranch",  // "inBranch" | "headOffice" | "branchAccountCenter" | "headOfficeAccountCenter"
          "Status": "0",  // "0" = Pending, "1" = Approved, "2" = Rejected
          "canApprove": true,  // ← Current user can approve this level
          "Designation_Name": "Branch Manager",
          "Comment": null,
          "Response_Date_Time": null
        },
        {
          "idapproval": 457,
          "Stage_No": 2,
          "Type": "headOffice",
          "Status": "0",
          "canApprove": false,  // ← Current user cannot approve (not head office)
          "Designation_Name": "Head Office Manager"
        }
      ]
    }
  ],
  "pagination": {
    "currentPage": 1,
    "totalPages": 1,
    "totalItems": 1,
    "itemsPerPage": 10
  }
}
```

**Key Fields:**
- `canApprove`: `true` if current user can approve this level (based on designation and branch)
- `idapproval`: Use this ID in `approve-or-reject-approval` endpoint
- `Type`: Determines who can approve:
  - `inBranch` - Users assigned to that branch
  - `headOffice` - Head office users (not assigned to branch)
  - `branchAccountCenter` - Account Center users in that branch
  - `headOfficeAccountCenter` - Account Center head office users

**Use Case:** Display pending approvals in subsystem UI, show which levels user can approve.

---

### 4. Approve/Reject Approval Level

**Approve or reject a specific approval level.**

**Endpoint:** `POST /api/approval/approve-or-reject-approval`

**Request Body:**
```json
{
  "approvalId": 456,  // ID from approvals array (idapproval)
  "responseType": "approved",  // "approved" | "rejected" | "rollback"
  "comment": "Approved by branch manager",  // Optional
  "nextApprovalStageNo": "" // Optional - For Ordered path (next stage number)
}
```

**Response (Not Final Approval):**
```json
{
  "success": true,
  "message": "Approval approved successfully",
  "approvalId": 456,
  "approvalRequestId": 123,
  "responseType": "approved",
  "isFinalApproval": false,  // ← More levels pending
  "isFullyApproved": false,
  "currentStageNo": 2  // Current stage (for Ordered path)
}
```

**Response (Final Approval):**
```json
{
  "success": true,
  "message": "Approval approved successfully",
  "approvalId": 457,
  "approvalRequestId": 123,
  "responseType": "approved",
  "isFinalApproval": true,  // ← All levels approved!
  "isFullyApproved": true,
  "currentStageNo": null,  // No more stages
  "finalizeResult": {
    // Handler result (customer IDs, etc.)
    "createdCustomerId": 456,
    "pawningCustomerId": 789
  }
}
```

**Response Types:**
- `"approved"` - Approve this level (Status = "1")
- `"rejected"` - Reject the entire request (Status = "2", all levels rejected)
- `"rollback"` - Rollback a previous approval (Status = "0")

**Use Case:** User clicks "Approve" or "Reject" button in subsystem UI.

**Important Notes:**
- If `isFinalApproval: true`, Account Center automatically runs the handler
- For customer operations: Customer is created automatically
- For other operations: Data is sent to subsystem endpoint automatically
- No need to poll or check status - Account Center handles everything

---

## Complete Workflow Example

### Scenario: Subsystem Approves Customer Creation

```javascript
// Step 1: Check if approval required
const approvalCheck = await approvalApi.checkApprovalProcess({
  companyId: 1,
  approvalName: "CUSTOMER CREATION",
  asipiyaSoftware: "pawning"
}, token);

if (approvalCheck.data.hasApprovalProcess) {
  // Step 2: Submit approval request
  const submitResult = await approvalApi.submitApprovalRequest({
    branchId: 10,
    asipiyaSoftware: "pawning",
    approvalName: "CUSTOMER CREATION",
    description: "Create customer John Doe",
    data: customerData
  }, token);
  
  // approvalRequestId = submitResult.approvalRequestId
  
  // Step 3: Get pending approvals (for UI display)
  const pendingApprovals = await approvalApi.getApprovalRequestsWithApprovals({
    branchId: 10,
    companyId: 1,
    asipiyaSoftware: "pawning",
    source: "subsystem",
    isHeadOffice: "false",
    statusFilter: "pending"
  }, token);
  
  // Step 4: User approves level
  const approveResult = await approvalApi.approveOrRejectApproval({
    approvalId: 456,  // From pendingApprovals.approvalRequests[0].approvals[0].idapproval
    responseType: "approved",
    comment: "Approved by branch manager",
    nextApprovalStageNo: 2
  }, token);
  
  // Step 5: Check if final approval
  if (approveResult.isFinalApproval) {
    // Customer already created automatically!
    console.log("Customer created:", approveResult.finalizeResult);
  }
}
```

---

## Approval Level Types

| Type | Who Can Approve | Description |
|------|-----------------|-------------|
| `inBranch` | Users assigned to that branch | Branch-level approval |
| `headOffice` | Head office users (not assigned to branch) | Head office approval |
| `branchAccountCenter` | Account Center users in that branch | Account Center branch approval |
| `headOfficeAccountCenter` | Account Center head office users | Account Center head office approval |

**Subsystems can approve:**
- ✅ `inBranch` - If user is assigned to that branch
- ✅ `headOffice` - If user is head office (not assigned to branch)

**Account Center UI can approve:**
- ✅ All types (if user has permissions)

---

## Authentication

All endpoints require JWT authentication:

**Header:**
```
Authorization: Bearer {accessToken}
```

**How to get token:**
- Subsystems authenticate users via their own login system
- Token is obtained from Account Center login endpoint (if using Account Center auth)
- Or use subsystem's own JWT token (if Account Center trusts it)

**See:** [EXTERNAL_SYSTEM_API_AUTH.md](./EXTERNAL_SYSTEM_API_AUTH.md) for detailed authentication guide.

---

## Error Responses

All endpoints return standard error format:

```json
{
  "success": false,
  "statusCode": 401,
  "message": "Unauthorized access. No valid authentication token found."
}
```

**Common Status Codes:**
- `400` - Bad Request (missing/invalid parameters)
- `401` - Unauthorized (missing/invalid token)
- `403` - Forbidden (user doesn't have permission)
- `404` - Not Found (approval request/level not found)
- `500` - Internal Server Error

---

## Helper Functions (Subsystem Implementation)

### Example: Approval API Helper

```javascript
// In Subsystem - utils/approvalApi.js

import axios from 'axios';

const ACCOUNT_CENTER_API_URL = process.env.ACCOUNT_CENTER_API_URL;

export const checkApprovalProcess = async (params, accessToken) => {
  const response = await axios.get(
    `${ACCOUNT_CENTER_API_URL}/api/approval/check-approval-process`,
    {
      params: {
        companyId: params.companyId,
        approvalName: params.approvalName,
        asipiyaSoftware: params.asipiyaSoftware
      },
      headers: {
        Authorization: `Bearer ${accessToken}`
      }
    }
  );
  return response.data;
};

export const submitApprovalRequest = async (data, accessToken) => {
  const response = await axios.post(
    `${ACCOUNT_CENTER_API_URL}/api/approval/submit-approval-request`,
    data,
    {
      headers: {
        Authorization: `Bearer ${accessToken}`,
        "Content-Type": "application/json"
      }
    }
  );
  return response.data;
};

export const getApprovalRequestsWithApprovals = async (params, accessToken) => {
  const queryString = new URLSearchParams({
    branchId: params.branchId,
    companyId: params.companyId,
    asipiyaSoftware: params.asipiyaSoftware,
    source: params.source || "subsystem",
    isHeadOffice: params.isHeadOffice || "false",
    ...(params.approvalName && { approvalName: params.approvalName }),
    ...(params.statusFilter && { statusFilter: params.statusFilter }),
    ...(params.page && { page: params.page }),
    ...(params.limit && { limit: params.limit })
  }).toString();
  
  const response = await axios.get(
    `${ACCOUNT_CENTER_API_URL}/api/approval/get-approval-requests-with-approvals?${queryString}`,
    {
      headers: {
        Authorization: `Bearer ${accessToken}`
      }
    }
  );
  
  return response.data;
};

export const approveOrRejectApproval = async (data, accessToken) => {
  const response = await axios.post(
    `${ACCOUNT_CENTER_API_URL}/api/approval/approve-or-reject-approval`,
    {
      approvalId: data.approvalId,
      responseType: data.responseType,  // "approved" | "rejected" | "rollback"
      comment: data.comment,
      nextApprovalStageNo: data.nextApprovalStageNo
    },
    {
      headers: {
        Authorization: `Bearer ${accessToken}`,
        "Content-Type": "application/json"
      }
    }
  );
  
  return response.data;
};
```

---

## Summary

### ✅ Available Endpoints for Subsystems:

1. **`GET /api/approval/check-approval-process`** - Check if approval required
2. **`POST /api/approval/submit-approval-request`** - Submit approval request
3. **`GET /api/approval/get-approval-requests-with-approvals`** - View pending approvals
4. **`POST /api/approval/approve-or-reject-approval`** - Approve/reject levels

### ✅ Key Features:

- **View approvals** - See all pending approvals with `canApprove` flag
- **Approve/reject** - Handle approval levels directly from subsystem UI
- **Automatic detection** - Account Center detects final approval automatically
- **Handler execution** - Account Center runs handlers automatically when all approved
- **Mixed approvals** - Some levels via subsystem, some via Account Center UI

### ✅ Documentation:

- **[SUBSYSTEM_APPROVAL_PROCESS.md](./SUBSYSTEM_APPROVAL_PROCESS.md)** - Complete workflow guide
- **[CUSTOMER_CREATION_COMPLETE_GUIDE.md](./CUSTOMER_CREATION_COMPLETE_GUIDE.md)** - Customer creation flows
- **[EXTERNAL_SYSTEM_API_AUTH.md](./EXTERNAL_SYSTEM_API_AUTH.md)** - Authentication guide

---

**All endpoints are ready for subsystems to use!** 🚀
