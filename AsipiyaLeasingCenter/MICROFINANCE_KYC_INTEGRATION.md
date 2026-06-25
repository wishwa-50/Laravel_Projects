# Microfinance KYC Integration with Account Center

This document explains how to set up KYC integration from the Microfinance system to Account Center, similar to how it's implemented for Pawning.

## Overview

When a user clicks "View Full KYC in Account Center" from the Microfinance system, it should open Account Center's KYC page in a new tab with the customer's data pre-loaded.

## Current Implementation (Pawning Reference)

### Pawning Side Implementation

**File:** `Pawning_System_Frontend/src/pages/KnowYourCustomer.jsx`

The Pawning system has a function that generates the Account Center KYC URL:

```javascript
const getKycUrl = () => {
  const origin = new URL(
    import.meta.env.VITE_ACCOUNT_CENTER_URL || "http://localhost:3000",
  ).origin;
  const token = sessionStorage.getItem("accessToken");
  const refresh = sessionStorage.getItem("refreshToken");
  const params = new URLSearchParams({
    pawningCustomerId: selectedCustomerId,
  });
  if (token) params.set("token", token);
  if (refresh) params.set("refresh", refresh);
  return `${origin}/kyc?${params.toString()}`;
};
```

And a button that opens it in a new tab:

```jsx
<a
  href={getKycUrl()}
  target="_blank"
  rel="noopener noreferrer"
  className="inline-flex items-center gap-2 px-6 py-3 rounded-lg text-base font-medium bg-blue-600 text-white hover:bg-blue-700 shadow-md hover:shadow-lg transition-all self-start"
>
  <Shield size={20} />
  View Full KYC in Account Center
</a>
```

### Account Center Side Implementation (Pawning)

**File:** `Account_Center_Frontend/src/pages/KYC.jsx`

Account Center reads the `pawningCustomerId` parameter from the URL:

```javascript
useEffect(() => {
  if (hasLoadedFromUrlRef.current) return;
  const params = new URLSearchParams(window.location.search);
  const customerId = params.get("customerId");
  const pawningCustomerId = params.get("pawningCustomerId");
  if (!customerId && !pawningCustomerId) return;

  const loadFromUrl = () => {
    if (customerId) {
      hasLoadedFromUrlRef.current = true;
      fetchKycCustomerById(customerId);
    } else if (pawningCustomerId) {
      hasLoadedFromUrlRef.current = true;
      fetchKycByPawningCustomerId(pawningCustomerId);
    }
  };
  // ... rest of the logic
}, [user, fetchKycCustomerById, fetchKycByPawningCustomerId]);
```

**File:** `Account_Center_Frontend/src/stores/useKycStore.js`

The store has a function to fetch KYC data by Pawning customer ID:

```javascript
fetchKycByPawningCustomerId: async (
  pawningCustomerId,
  fallbackCustomer = null,
) => {
  // ... implementation
  const res = await axiosInstance.get(
    `/customer/kyc-by-pawning/${pawningCustomerId}`,
  );
  // ... handle response
};
```

**Backend API:** `Account_Center_Backend/controllers/customer.controller.js`

The backend has an endpoint:

- `GET /api/customer/kyc-by-pawning/:pawningCustomerId`

## Implementation Steps for Microfinance

### Step 1: Backend API Endpoints

Add the following endpoints to `Account_Center_Backend/controllers/customer.controller.js`:

#### 1.1. Get Company Customer ID by Microfinance Customer ID

```javascript
// GET /api/customer/company-customer-by-microfinance/:microfinanceCustomerId
export const getCompanyCustomerByMicrofinanceId = async (req, res, next) => {
  try {
    const { microfinanceCustomerId } = req.params;

    if (!microfinanceCustomerId) {
      return next(errorHandler(400, "Microfinance Customer ID is required"));
    }

    const [customer] = await pool.query(
      `SELECT idCompany_Customer 
       FROM company_customer 
       WHERE isMicrofinanceUserId = ?`,
      [microfinanceCustomerId],
    );

    if (customer.length === 0) {
      return res.status(200).json({
        success: true,
        idCompany_Customer: null,
        message: "No company customer found for this microfinance customer ID",
      });
    }

    res.status(200).json({
      success: true,
      idCompany_Customer: customer[0].idCompany_Customer,
    });
  } catch (error) {
    console.error("Get Company Customer by Microfinance ID error:", error);
    return next(errorHandler(500, "Internal Server Error"));
  }
};
```

#### 1.2. Get Full KYC Data by Microfinance Customer ID

```javascript
// GET /api/customer/kyc-by-microfinance/:microfinanceCustomerId
export const getKycByMicrofinanceCustomerId = async (req, res, next) => {
  try {
    const { microfinanceCustomerId } = req.params;

    if (!microfinanceCustomerId) {
      return next(errorHandler(400, "Microfinance Customer ID is required"));
    }

    // First, get the company customer ID
    const [companyCustomer] = await pool.query(
      `SELECT idCompany_Customer 
       FROM company_customer 
       WHERE isMicrofinanceUserId = ?`,
      [microfinanceCustomerId],
    );

    if (companyCustomer.length === 0) {
      return res.status(404).json({
        success: false,
        message: "Customer not found",
      });
    }

    const companyCustomerId = companyCustomer[0].idCompany_Customer;

    // Then fetch full KYC data using existing function
    // (You can reuse the logic from getKycByPawningCustomerId)
    // This should return customer data, loans, payments, etc.

    // Example structure (adjust based on your actual implementation):
    const [customerData] = await pool.query(
      `SELECT * FROM company_customer WHERE idCompany_Customer = ?`,
      [companyCustomerId],
    );

    // Fetch microfinance-specific data (loans, payments, etc.)
    // This would require integration with Microfinance system API
    // or fetching from a shared database

    res.status(200).json({
      success: true,
      customer: customerData[0],
      // Add microfinance-specific data here
      // loans: [...],
      // payments: [...],
    });
  } catch (error) {
    console.error("Get KYC by Microfinance Customer ID error:", error);
    return next(errorHandler(500, "Internal Server Error"));
  }
};
```

#### 1.3. Add Routes

Add to `Account_Center_Backend/routes/customer.route.js`:

```javascript
import {
  // ... existing imports
  getCompanyCustomerByMicrofinanceId,
  getKycByMicrofinanceCustomerId,
} from "../controllers/customer.controller.js";

// Add routes
route.get(
  "/company-customer-by-microfinance/:microfinanceCustomerId",
  protectedRoute,
  getCompanyCustomerByMicrofinanceId,
);

route.get(
  "/kyc-by-microfinance/:microfinanceCustomerId",
  protectedRoute,
  getKycByMicrofinanceCustomerId,
);
```

### Step 2: Frontend Store Updates

**File:** `Account_Center_Frontend/src/stores/useKycStore.js`

Add the following functions:

```javascript
resolveCompanyCustomerByMicrofinanceId: async (microfinanceCustomerId) => {
  if (!microfinanceCustomerId) return null;
  try {
    const res = await axiosInstance.get(
      `/customer/company-customer-by-microfinance/${microfinanceCustomerId}`
    );
    return res.data?.idCompany_Customer ?? null;
  } catch (error) {
    console.error(
      "Error resolving microfinance customer to company customer:",
      error
    );
    return null;
  }
},

fetchKycByMicrofinanceCustomerId: async (
  microfinanceCustomerId,
  fallbackCustomer = null
) => {
  if (!microfinanceCustomerId) {
    set((state) => ({
      selectedKycCustomer: fallbackCustomer,
      loading: { ...state.loading, isFetchingKycCustomerDetail: false },
    }));
    return fallbackCustomer;
  }
  try {
    set((state) => ({
      loading: { ...state.loading, isFetchingKycCustomerDetail: true },
      error: { ...state.error, isFetchingKycCustomerDetail: false },
    }));
    const res = await axiosInstance.get(
      `/customer/kyc-by-microfinance/${microfinanceCustomerId}`
    );
    const customerData = res.data?.customer ?? null;
    set((state) => ({
      selectedKycCustomer: customerData,
      loading: { ...state.loading, isFetchingKycCustomerDetail: false },
      error: { ...state.error, isFetchingKycCustomerDetail: false },
    }));
    return customerData;
  } catch (error) {
    set((state) => ({
      selectedKycCustomer: fallbackCustomer,
      loading: { ...state.loading, isFetchingKycCustomerDetail: false },
      error: { ...state.error, isFetchingKycCustomerDetail: true },
    }));
    toastService.showError(
      error.response?.data?.message ||
        "Failed to fetch customer KYC data from Microfinance"
    );
    console.error("Fetch KYC by Microfinance Customer ID error:", error);
    return fallbackCustomer;
  }
},
```

### Step 3: Frontend KYC Page Updates

**File:** `Account_Center_Frontend/src/pages/KYC.jsx`

Update the `useEffect` hook to handle `microfinanceCustomerId`:

```javascript
// Support opening KYC with pre-selected customer from URL (e.g. from Microfinance "View KYC in Account Center")
useEffect(() => {
  if (hasLoadedFromUrlRef.current) return;
  const params = new URLSearchParams(window.location.search);
  const customerId = params.get("customerId");
  const pawningCustomerId = params.get("pawningCustomerId");
  const microfinanceCustomerId = params.get("microfinanceCustomerId"); // ADD THIS
  if (!customerId && !pawningCustomerId && !microfinanceCustomerId) return; // UPDATE THIS

  const loadFromUrl = () => {
    if (customerId) {
      hasLoadedFromUrlRef.current = true;
      fetchKycCustomerById(customerId);
    } else if (pawningCustomerId) {
      hasLoadedFromUrlRef.current = true;
      fetchKycByPawningCustomerId(pawningCustomerId);
    } else if (microfinanceCustomerId) {
      // ADD THIS
      hasLoadedFromUrlRef.current = true;
      fetchKycByMicrofinanceCustomerId(microfinanceCustomerId); // ADD THIS
    }
  };

  if (user) {
    loadFromUrl();
  } else {
    // Auth may still be in progress - retry when user becomes available (max 5s)
    let attempts = 0;
    const maxAttempts = 25;
    const interval = setInterval(() => {
      attempts++;
      const u = useUserStore.getState().user;
      if (u && !hasLoadedFromUrlRef.current) {
        clearInterval(interval);
        loadFromUrl();
      } else if (attempts >= maxAttempts) {
        clearInterval(interval);
      }
    }, 200);
    return () => clearInterval(interval);
  }
}, [
  user,
  fetchKycCustomerById,
  fetchKycByPawningCustomerId,
  fetchKycByMicrofinanceCustomerId,
]); // UPDATE THIS
```

Also import the new function:

```javascript
import {
  // ... existing imports
  fetchKycByMicrofinanceCustomerId, // ADD THIS
} from "../stores/useKycStore";
```

### Step 4: Microfinance Frontend Implementation

**File:** `Microfinance_System_Frontend/src/pages/KnowYourCustomer.jsx` (or similar)

Add a function to generate the Account Center KYC URL:

```javascript
const getKycUrl = () => {
  const origin = new URL(
    import.meta.env.VITE_ACCOUNT_CENTER_URL || "http://localhost:3000",
  ).origin;
  const token = sessionStorage.getItem("accessToken");
  const refresh = sessionStorage.getItem("refreshToken");
  const params = new URLSearchParams({
    microfinanceCustomerId: selectedCustomerId, // Use microfinance customer ID
  });
  if (token) params.set("token", token);
  if (refresh) params.set("refresh", refresh);
  return `${origin}/kyc?${params.toString()}`;
};
```

Add a button to open Account Center KYC:

```jsx
<a
  href={getKycUrl()}
  target="_blank"
  rel="noopener noreferrer"
  className="inline-flex items-center gap-2 px-6 py-3 rounded-lg text-base font-medium bg-blue-600 text-white hover:bg-blue-700 shadow-md hover:shadow-lg transition-all self-start"
>
  <Shield size={20} />
  View Full KYC in Account Center
</a>
```

**Note:** Make sure to import `Shield` icon from `lucide-react` or your icon library.

### Step 5: Environment Variables

Ensure both systems have the correct environment variables:

**Microfinance System `.env`:**

```env
VITE_ACCOUNT_CENTER_URL=http://localhost:3000
# or production URL: https://accountcenter.yourdomain.com
```

**Account Center `.env` (if needed):**

```env
VITE_MICROFINANCE_URL=http://localhost:PORT
```

## Testing Checklist

- [ ] Backend endpoint `/api/customer/company-customer-by-microfinance/:id` returns correct company customer ID
- [ ] Backend endpoint `/api/customer/kyc-by-microfinance/:id` returns full KYC data
- [ ] Frontend store functions `resolveCompanyCustomerByMicrofinanceId` and `fetchKycByMicrofinanceCustomerId` work correctly
- [ ] KYC page loads customer data when `microfinanceCustomerId` is in URL
- [ ] Microfinance system generates correct URL with `microfinanceCustomerId` parameter
- [ ] Clicking "View Full KYC in Account Center" opens Account Center in a new tab
- [ ] Customer data displays correctly in Account Center KYC page
- [ ] Authentication tokens are passed correctly in URL

## URL Format

The final URL format should be:

```
https://accountcenter.yourdomain.com/kyc?customerId=123&token=ACCESS_TOKEN&refresh=REFRESH_TOKEN
```

## Notes

1. **Security**: Tokens are passed in URL parameters. Consider using POST requests or secure token exchange if security is a concern.

2. **Error Handling**: Ensure proper error handling if:
   - Microfinance customer ID doesn't exist
   - Customer is not linked to a company customer
   - Authentication fails

3. **Data Synchronization**: Ensure that Microfinance customer data is properly synced with Account Center's `company_customer` table, specifically the `isMicrofinanceUserId` field.

4. **Consistency**: Follow the same pattern as Pawning implementation for consistency across systems.

## Related Files

- `Account_Center_Backend/controllers/customer.controller.js` - Backend API endpoints
- `Account_Center_Backend/routes/customer.route.js` - Route definitions
- `Account_Center_Frontend/src/stores/useKycStore.js` - Frontend store functions
- `Account_Center_Frontend/src/pages/KYC.jsx` - KYC page component
- `Pawning_System_Frontend/src/pages/KnowYourCustomer.jsx` - Reference implementation
- `Microfinance_System_Frontend/src/pages/KnowYourCustomer.jsx` - Microfinance implementation
