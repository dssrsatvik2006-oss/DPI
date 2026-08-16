# Installation & Quick Start Guide

## System Requirements

- **OS**: Windows, Linux, or macOS
- **Web Server**: Apache (XAMPP/WAMP)
- **Database**: MySQL 5.7+
- **PHP**: 7.0+
- **Java**: JDK 8+ (optional, for fraud engine compilation)
- **Browser**: Chrome, Firefox, Safari, or Edge (latest versions)

---

## Installation Steps

### 1. Extract Project Files

If you haven't already, copy the project to XAMPP:

```
Copy to: C:\xampp\htdocs\digital-lending-fraud\
```

Ensure folder structure:
```
digital-lending-fraud/
├── api/
├── config/
├── css/
├── database/
├── js/
├── pages/
├── java-fraud-engine/
├── index.html
├── install.php
├── README.md
└── INSTALLATION.md
```

---

### 2. Start XAMPP Services

**Windows**:
1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Click "Start" next to MySQL
4. Wait for both to show running (green)

**Linux**:
```bash
sudo /opt/lampp/lampp start
```

**macOS**:
```bash
cd /Applications/XAMPP/
./xamppfiles/bin/lampp start
```

---

### 3. Initialize Database

**Method A: Auto Installation (Recommended)**

1. Open your browser
2. Navigate to: `http://localhost/digital-lending-fraud/install.php`
3. Wait for success message
4. Database will be created with schema and sample data

**Method B: Manual Installation**

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create new database: `digital_lending_fraud`
3. Go to Import tab
4. Choose file: `database/schema.sql`
5. Click Import
6. Then import: `database/sample_data.sql`

---

### 4. Verify Installation

1. Open: `http://localhost/digital-lending-fraud/`
2. You should see the Dashboard
3. Check statistics are loading (e.g., "Total Users: 10")
4. If data loads, installation is successful!

---

## Troubleshooting

### "Database connection failed"
**Solution**:
- Ensure MySQL is running in XAMPP
- Check `config/database.php`:
  - DB_HOST: localhost
  - DB_USER: root
  - DB_PASS: (empty)
  - DB_NAME: digital_lending_fraud

### "API endpoints not found"
**Solution**:
- Check Apache is running
- Verify project folder path
- Ensure URL is: `http://localhost/digital-lending-fraud/`

### "install.php shows error"
**Solution**:
- Check error message in browser
- Verify MySQL credentials in `config/database.php`
- Manually run schema.sql in phpMyAdmin

### "JavaScript errors in console"
**Solution**:
- Open browser Developer Tools (F12)
- Check console for specific errors
- Verify API_BASE_URL in `js/app.js` is correct

### "Pages not loading styles"
**Solution**:
- Clear browser cache (Ctrl+Shift+Delete)
- Check CSS files exist in `css/` folder
- Verify CSS paths in HTML files

---

## Quick Test

### Test 1: View Dashboard
1. Navigate to: `http://localhost/digital-lending-fraud/`
2. You should see 6 stat cards with numbers
3. Risk distribution should show LOW/MEDIUM/HIGH counts

**Expected**: Dashboard loads with sample data

### Test 2: Add a User
1. Click "Users" in sidebar
2. Click "+ Add User" button
3. Fill form:
   - Name: Test User
   - DOB: 1995-03-15
   - Gender: Male
   - Mobile: 9876543210
   - Email: testuser@example.com
   - Aadhaar: 123456789012
   - PAN: ABCDE1234F
   - Address: Test Address
4. Click "Add User"

**Expected**: Success message, user appears in table

### Test 3: Verify eKYC
1. Click "eKYC Verification" in sidebar
2. Enter User ID: 1
3. Click "Verify KYC"

**Expected**: KYC status shows "VERIFIED" with score 95

### Test 4: View Sessions
1. Click "SSO Sessions" in sidebar
2. Should see list of session logs

**Expected**: Table shows 20+ session records

### Test 5: Add Transaction
1. Click "Transactions" in sidebar
2. Click "+ Add Transaction"
3. Fill form:
   - User ID: 1
   - Type: LOAN_DISBURSEMENT
   - Amount: 50000
   - Merchant: Test Bank
   - Location: Mumbai
   - Payment Method: Bank Transfer
4. Click "Add Transaction"

**Expected**: Success message, transaction in table

### Test 6: Analyze Fraud
1. Click "Fraud Analysis" in sidebar
2. Enter User ID: 1
3. Click "Analyze Fraud Risk"

**Expected**: 
- Fraud Score displays (should be ~15-25 for user 1)
- Risk Level shows "LOW RISK"
- Fraud indicators listed

### Test 7: High Risk User
1. Go to Fraud Analysis
2. Enter User ID: 5
3. Click "Analyze Fraud Risk"

**Expected**:
- Fraud Score higher (~60-75)
- Risk Level shows "HIGH RISK"
- Multiple fraud indicators listed

---

## Folder Structure Explanation

```
digital-lending-fraud/
│
├── api/                       # REST API endpoints
│   ├── users/
│   │   ├── create.php        # Create new user
│   │   └── list.php          # List users
│   ├── ekyc/
│   │   ├── verify.php        # Verify KYC
│   │   └── status.php        # Get KYC status
│   ├── session/
│   │   ├── create.php        # Create session log
│   │   └── logs.php          # Get session logs
│   ├── transactions/
│   │   ├── create.php        # Add transaction
│   │   └── list.php          # Get transactions
│   ├── fraud/
│   │   ├── analyze.php       # Analyze fraud risk
│   │   ├── result.php        # Get fraud results
│   │   └── java-wrapper.php  # Call Java engine
│   └── dashboard/
│       └── stats.php         # Get dashboard stats
│
├── config/
│   └── database.php          # Database configuration
│
├── css/
│   ├── style.css             # Main stylesheet
│   └── dashboard.css         # Dashboard styles
│
├── js/
│   ├── app.js                # Utility functions & API
│   ├── dashboard.js          # Dashboard logic
│   ├── ekyc.js               # eKYC logic
│   ├── sessions.js           # Sessions logic
│   ├── transactions.js       # Transactions logic
│   ├── fraud.js              # Fraud analysis logic
│   └── users.js              # Users logic
│
├── pages/
│   ├── users.html            # Users page
│   ├── ekyc.html             # eKYC page
│   ├── sessions.html         # Sessions page
│   ├── transactions.html     # Transactions page
│   └── fraud-analysis.html   # Fraud analysis page
│
├── database/
│   ├── schema.sql            # Database schema
│   └── sample_data.sql       # Sample data (10 users)
│
├── java-fraud-engine/
│   ├── FraudFeatures.java    # Feature data class
│   ├── FraudDetectionEngine.java   # Main algorithm
│   ├── FraudResult.java      # Result data class
│   ├── RiskLevel.java        # Risk level enum
│   ├── Main.java             # Entry point
│   └── compile.bat           # Compilation script
│
├── index.html                # Dashboard page
├── install.php               # Installation script
├── README.md                 # Complete documentation
└── INSTALLATION.md           # This file
```

---

## Database Information

### Database Name
`digital_lending_fraud`

### Tables
1. **users** - User master data (10 sample records)
2. **ekyc_verification** - eKYC verification results
3. **session_logs** - Login/session records (~20 samples)
4. **transactions** - Transaction records (~45 samples)
5. **fraud_analysis** - Fraud analysis results

### Access phpMyAdmin
- URL: `http://localhost/phpmyadmin`
- Username: root
- Password: (leave empty)
- Database: digital_lending_fraud

---

## API Documentation

### Users API
```
POST /api/users/create.php
{
  "full_name": "John Doe",
  "dob": "1990-05-15",
  "gender": "M",
  "mobile": "9876543210",
  "email": "john@example.com",
  "aadhaar": "123456789012",
  "pan": "ABCDE1234F",
  "address": "123 Main St"
}

GET /api/users/list.php
GET /api/users/list.php?id=1
```

### eKYC API
```
POST /api/ekyc/verify.php
{"user_id": 1}

GET /api/ekyc/status.php?user_id=1
```

### Session API
```
POST /api/session/create.php
{
  "user_id": 1,
  "device_type": "Desktop",
  "browser": "Chrome",
  "ip_address": "192.168.1.1",
  "location": "Mumbai, India"
}

GET /api/session/logs.php
GET /api/session/logs.php?user_id=1
```

### Transactions API
```
POST /api/transactions/create.php
{
  "user_id": 1,
  "transaction_type": "LOAN_DISBURSEMENT",
  "amount": 100000,
  "merchant": "Bank Name",
  "location": "Mumbai",
  "payment_method": "Bank Transfer",
  "transaction_status": "SUCCESS"
}

GET /api/transactions/list.php
GET /api/transactions/list.php?user_id=1
```

### Fraud Analysis API
```
POST /api/fraud/analyze.php
{"user_id": 1}

GET /api/fraud/result.php?user_id=1
GET /api/fraud/result.php?analysis_id=1
```

### Dashboard API
```
GET /api/dashboard/stats.php
```

---

## Next Steps

1. **Explore Dashboard**: View statistics and risk distribution
2. **Test eKYC**: Verify users and see KYC scores
3. **Monitor Sessions**: Check login patterns and risk indicators
4. **Add Transactions**: Test transaction analysis
5. **Run Fraud Analysis**: Analyze fraud risk for different users
6. **Review Logs**: Check browser console and server logs

---

## Performance Tips

1. **Clear browser cache**: Ctrl+Shift+Delete
2. **Check browser console**: F12 → Console tab
3. **Monitor database**: phpMyAdmin
4. **Review PHP errors**: Check Apache error log

---

## Support

For issues or questions:
- Read the README.md for full documentation
- Check PHP error logs in XAMPP
- Review browser console for JavaScript errors
- Verify database connection in config/database.php

---

**Status**: Ready for Testing  
**Last Updated**: August 14, 2026
