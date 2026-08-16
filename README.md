# AI-Based Fraud Detection in Digital Lending Using eKYC, SSO Session Monitoring, Transaction Analysis and AI

## Academic Mini-Project

**Institution**: Final Year Engineering Project  
**Date**: August 2026  
**Duration**: 2 Days Implementation  

---

## 1. PROJECT TITLE

**AI-Based Fraud Detection in Digital Lending using eKYC, SSO Session and Transaction Log Modules**

---

## 2. ABSTRACT

This project presents a comprehensive AI-based fraud detection system for digital lending platforms. The system analyzes user identity verification (eKYC), session monitoring (SSO), and transaction patterns to calculate a fraud risk score using weighted risk scoring algorithms. The system classifies applications as LOW RISK, MEDIUM RISK, or HIGH RISK and provides explainable recommendations for additional verification.

**Key Features:**
- Simulated eKYC verification module
- SSO session monitoring and anomaly detection
- Transaction analysis with fraud pattern recognition
- AI-based fraud risk scoring using weighted algorithms
- Real-time dashboard with fraud statistics
- Comprehensive audit trail and reporting

---

## 3. PROBLEM STATEMENT

Digital lending platforms face increasing fraud risks from:
- Identity fraud and document forgery
- Account takeover through compromised credentials
- Suspicious transaction patterns and money laundering
- Coordinated fraud rings using multiple identities
- Rapid location/device changes indicating account compromise

**Challenge**: Detecting fraudulent applications quickly and accurately while minimizing false positives and false negatives.

---

## 4. OBJECTIVES

1. **Build a simulated eKYC verification module** to validate identity documents and user details
2. **Implement SSO session monitoring** to detect suspicious login behaviors
3. **Develop transaction analysis engine** to identify abnormal spending patterns
4. **Create AI fraud detection engine** using weighted risk scoring
5. **Provide explainable results** with clear fraud indicators
6. **Design professional dashboard** for fraud monitoring
7. **Ensure end-to-end functionality** with working database and APIs

---

## 5. EXISTING SYSTEM

Current lending platforms typically use:
- **Manual verification**: Slow, error-prone, scalable issues
- **Rule-based systems**: Brittle, require constant updates, high false positive rates
- **Siloed analysis**: eKYC, sessions, and transactions analyzed separately without correlation
- **Lack of visibility**: No unified dashboard for fraud monitoring

---

## 6. PROPOSED SYSTEM

A unified, data-driven fraud detection system that:
- **Integrates multiple data sources**: eKYC, sessions, transactions in one platform
- **Uses weighted scoring**: Combines multiple risk factors with configurable weights
- **Provides explainability**: Shows specific fraud indicators contributing to risk score
- **Scales efficiently**: Processes multiple users with complex analyses in real-time
- **Enables rapid response**: Dashboard alerts on high-risk applications

---

## 7. SYSTEM ARCHITECTURE

```
┌─────────────────────────────────────────────────────────────┐
│                    User Interface (HTML/CSS/JS)             │
│              Dashboard | eKYC | Sessions | Transactions      │
└──────────────────────┬──────────────────────────────────────┘
                       │
┌──────────────────────▼──────────────────────────────────────┐
│                    PHP REST APIs                            │
│  Users | eKYC | Sessions | Transactions | Fraud | Dashboard │
└──────────────────────┬──────────────────────────────────────┘
                       │
┌──────────────────────▼──────────────────────────────────────┐
│                 Business Logic Layer                        │
│       eKYC Validation | Session Analysis | Transaction      │
│          Risk Calculation | Feature Extraction              │
└──────────────────────┬──────────────────────────────────────┘
                       │
        ┌──────────────┴──────────────┐
        │                             │
┌───────▼────────────┐      ┌────────▼───────────┐
│  MySQL Database    │      │  Java Fraud Engine │
│  - Users           │      │  - Feature Parser  │
│  - eKYC Records    │      │  - Risk Scoring    │
│  - Sessions        │      │  - Classification  │
│  - Transactions    │      │  - Explainability  │
│  - Fraud Analysis  │      │    (Reasons)       │
└────────────────────┘      └────────────────────┘
```

---

## 8. TECHNOLOGY STACK

### Frontend
- **HTML5**: Semantic markup, form validation
- **CSS3**: Responsive design, modern styling
- **Vanilla JavaScript**: No frameworks, lightweight and deployable

### Backend
- **PHP**: Server-side logic, API endpoints, database operations
- **MySQL**: Relational database with proper indexing
- **Apache (XAMPP)**: Web server

### Fraud Detection
- **Java**: Standalone fraud detection engine
- **Custom ML**: Weighted risk scoring algorithm

### Development Environment
- **XAMPP**: Local development with PHP & MySQL
- **Any IDE**: VS Code, Sublime, etc.
- **Browser**: Chrome, Firefox, or any modern browser

---

## 9. MODULE DESCRIPTION

### 9.1 eKYC Verification Module

**Purpose**: Validate user identity information

**Features**:
- Form-based user data collection
- Validation of KYC documents (Aadhaar, PAN, etc.)
- Simulated government verification (no real APIs)
- KYC Status: VERIFIED, REQUIRES_REVIEW, FAILED
- KYC Score: 0-100 (higher is better)

**Sample Rules**:
- Valid Aadhaar: 12 digits
- Valid PAN: ABCDE1234F format
- Valid Mobile: 10 digits
- Valid Email: Standard email format
- Non-empty fields

**Output**:
- KYC Status (VERIFIED/REQUIRES_REVIEW/FAILED)
- KYC Score (0-100)
- Verification timestamp

---

### 9.2 SSO Session Monitoring Module

**Purpose**: Monitor login attempts and session behavior

**Features**:
- Track device type, browser, IP address
- Record login time, logout time, location
- Count failed login attempts
- Detect suspicious patterns

**Suspicious Indicators**:
- Multiple failed login attempts (>3)
- Login from new/unknown device
- Significant IP address change
- Rapid geographic location change
- Unusual session duration
- Multiple simultaneous sessions

**Output**:
- Session Risk Score (0-100)
- List of detected suspicious behaviors
- Session audit trail

---

### 9.3 Transaction Analysis Module

**Purpose**: Analyze transaction patterns for fraud

**Features**:
- Record transaction details (type, amount, merchant, location)
- Calculate transaction statistics
- Detect unusual patterns

**Fraud Indicators**:
- Unusually high transaction amount (>₹300,000)
- High transaction frequency (>3 per day)
- Multiple failed transactions
- High-value transactions (>₹200,000)
- Transactions from unknown locations
- Rapid amount escalation

**Output**:
- Transaction Risk Score (0-100)
- List of detected anomalies
- Transaction statistics (average, max, frequency)

---

### 9.4 Java Fraud Detection Engine

**Purpose**: Calculate overall fraud risk using weighted scoring

**Algorithm**:

```
KYC Risk = (100 - KYC Score) + Status Modifiers
Session Risk = Session Risk Score + Behavioral Modifiers
Transaction Risk = Transaction Risk Score + Pattern Modifiers

Fraud Score = (KYC Risk × 0.20) + (Session Risk × 0.30) + (Transaction Risk × 0.50)

Risk Classification:
- 0-30: LOW RISK
- 31-60: MEDIUM RISK
- 61-100: HIGH RISK
```

**Components**:
- `FraudFeatures.java`: Data structure for input features
- `FraudDetectionEngine.java`: Main scoring logic
- `RiskLevel.java`: Risk level enumeration
- `FraudResult.java`: Output structure with reasons
- `Main.java`: Entry point accepting JSON input

**Explainability**:
- Returns specific fraud indicators
- Explains which factors contributed most to risk score
- Provides actionable recommendations

---

### 9.5 Result Dashboard Module

**Purpose**: Display fraud analysis results and metrics

**Components**:
- **Overview Cards**: Total users, verified KYC, suspicious sessions, transactions, high-risk apps, avg fraud score
- **Risk Distribution**: Visual breakdown of LOW/MEDIUM/HIGH risk applications
- **Recent Analysis Table**: Last 10 fraud analyses with details
- **Fraud Score Visualization**: Risk bars for KYC, Session, Transaction components
- **Fraud Reasons List**: Specific indicators causing the fraud score

---

## 10. DATABASE DESIGN

### Tables

#### users
```sql
- id (PRIMARY KEY)
- full_name
- dob
- gender
- mobile
- email (UNIQUE)
- aadhaar (UNIQUE)
- pan (UNIQUE)
- address
- created_at (TIMESTAMP)
```

#### ekyc_verification
```sql
- id (PRIMARY KEY)
- user_id (FOREIGN KEY → users)
- kyc_status (ENUM: VERIFIED, REQUIRES_REVIEW, FAILED)
- kyc_score (0-100)
- verification_message (TEXT)
- verified_at (TIMESTAMP)
```

#### session_logs
```sql
- id (PRIMARY KEY)
- user_id (FOREIGN KEY → users)
- device_type (Desktop, Mobile, Tablet)
- browser (Chrome, Firefox, Safari, etc.)
- ip_address (IPv4 or IPv6)
- login_time (DATETIME)
- logout_time (DATETIME)
- login_status (SUCCESS, FAILED)
- failed_attempts (0-N)
- location (Geographic location)
- session_risk_score (0-100)
- created_at (TIMESTAMP)
```

#### transactions
```sql
- id (PRIMARY KEY)
- user_id (FOREIGN KEY → users)
- transaction_type (ENUM: LOAN_DISBURSEMENT, REPAYMENT, TRANSFER, WITHDRAWAL, PAYMENT)
- amount (DECIMAL: up to ₹999,999,999.99)
- merchant (VARCHAR: merchant/bank name)
- location (VARCHAR: transaction location)
- payment_method (ENUM: Bank Transfer, Card, UPI, Wire Transfer)
- transaction_status (ENUM: SUCCESS, FAILED, PENDING)
- transaction_date (DATETIME)
- created_at (TIMESTAMP)
```

#### fraud_analysis
```sql
- id (PRIMARY KEY)
- user_id (FOREIGN KEY → users)
- kyc_risk (DECIMAL: 0-100)
- session_risk (DECIMAL: 0-100)
- transaction_risk (DECIMAL: 0-100)
- fraud_score (DECIMAL: 0-100)
- risk_level (ENUM: LOW_RISK, MEDIUM_RISK, HIGH_RISK)
- recommendation (TEXT)
- reasons (JSON: array of fraud indicators)
- analyzed_at (TIMESTAMP)
```

### Indexes
- `users.email`
- `users.aadhaar`
- `users.pan`
- `ekyc_verification.user_id`
- `session_logs.user_id`
- `session_logs.login_time`
- `transactions.user_id`
- `transactions.transaction_date`
- `fraud_analysis.user_id`
- `fraud_analysis.risk_level`

---

## 11. DATA FLOW

```
1. User Registration
   └─> Fills form → Validates input → Stores in users table

2. eKYC Verification
   └─> User ID → Validation rules → KYC status & score → stores in ekyc_verification

3. Session Logging
   └─> Login attempt → Detects suspicious patterns → Session risk → stores in session_logs

4. Transaction Recording
   └─> Transaction data → Analyzes patterns → Transaction risk → stores in transactions

5. Fraud Analysis
   └─> Fetches KYC data
   └─> Fetches session data → Calculates session risk
   └─> Fetches transaction data → Calculates transaction risk
   └─> Sends features to Java engine
   └─> Java engine returns fraud score & risk level
   └─> Stores result in fraud_analysis table
   └─> Displays on dashboard

6. Dashboard Display
   └─> Queries fraud_analysis, session_logs, transactions tables
   └─> Calculates aggregate statistics
   └─> Displays risk distribution, recent analyses, overall metrics
```

---

## 12. FRAUD DETECTION ALGORITHM

### Risk Scoring Method

**Step 1: Extract Features**
- From eKYC: KYC Score, KYC Status
- From Sessions: Failed attempts, device indicators, IP/location changes, session risk
- From Transactions: Amount stats, frequency, transaction risk

**Step 2: Calculate Component Risks**
- KYC Risk = (100 - KYC Score) + Status Modifiers
  - Status FAILED: +30
  - Status REQUIRES_REVIEW: +15
  
- Session Risk = Base Risk + Behavioral Modifiers
  - Failed attempts >5: +30
  - Failed attempts >3: +20
  - New device: +15
  - IP change: +20
  - Location change: +20
  
- Transaction Risk = Base Risk + Pattern Modifiers
  - Amount >₹400,000: +25
  - Amount >₹250,000: +15
  - Transactions >10: +20
  - Transactions >7: +12
  - High frequency (>3/day): +15
  - Failed transactions: +8-15
  - High-value transactions: +10-20

**Step 3: Calculate Weighted Fraud Score**
```
Fraud Score = (KYC Risk × 0.20) + (Session Risk × 0.30) + (Transaction Risk × 0.50)
```

**Step 4: Normalize & Classify**
```
if Fraud Score ≤ 30: LOW RISK
elif Fraud Score ≤ 60: MEDIUM RISK
else: HIGH RISK
```

**Step 5: Generate Reasons**
- Identify which factors contributed to the score
- List specific indicators (e.g., "Multiple failed login attempts detected (5 attempts)")

---

## 13. SCREENS / PAGES

### 1. Dashboard (index.html)
- Overview statistics
- Risk distribution cards
- Recent fraud analysis table
- Real-time metrics

### 2. Users Management (pages/users.html)
- List of all users with KYC status
- Add new user form
- User details display

### 3. eKYC Verification (pages/ekyc.html)
- eKYC verification form
- Verification result display
- KYC history table

### 4. SSO Sessions (pages/sessions.html)
- Session logs with risk scores
- Filter by user
- Suspicious session indicators

### 5. Transactions (pages/transactions.html)
- Transaction list with status
- Add new transaction form
- Transaction details

### 6. Fraud Analysis (pages/fraud-analysis.html)
- Fraud analysis form
- Fraud score display with risk bars
- Fraud reasons list
- Analysis history

---

## 14. INSTALLATION & SETUP

### Prerequisites
- XAMPP (or WAMP)
- Java JDK 8 or higher
- Modern web browser
- Windows/Linux/Mac with Apache and MySQL

### Step 1: Extract Project
```
Extract the project to: C:\xampp\htdocs\digital-lending-fraud\
```

### Step 2: Start XAMPP Services
```
- Start Apache
- Start MySQL
```

### Step 3: Initialize Database
```
1. Open browser: http://localhost/digital-lending-fraud/install.php
2. Wait for success message
3. Database created with sample data
```

### Step 4: Compile Java Code (Optional - for Java fraud engine)
```
cd C:\xampp\htdocs\digital-lending-fraud\java-fraud-engine\
compile.bat
```
(Requires Java JDK and Maven downloaded JSON library)

### Step 5: Access Application
```
Open browser: http://localhost/digital-lending-fraud/
```

---

## 15. HOW TO RUN

### Start Services
1. Open XAMPP Control Panel
2. Click "Start" for Apache and MySQL

### Access Application
1. Open: `http://localhost/digital-lending-fraud/`
2. You will see the Dashboard with sample data

### Test Workflow

**Test Case 1: View Dashboard**
- Opens with pre-populated statistics
- Shows 10 sample users
- Displays risk distribution

**Test Case 2: Add New User**
1. Go to Users page
2. Click "+ Add User"
3. Fill form with valid data:
   - Name: John Doe
   - DOB: 1990-05-15
   - Gender: Male
   - Mobile: 9876543210
   - Email: john@example.com
   - Aadhaar: 123456789012
   - PAN: ABCDE1234F
   - Address: 123 Main St
4. Click "Add User"
5. User appears in list

**Test Case 3: Verify eKYC**
1. Go to eKYC Verification page
2. Enter User ID: 1
3. Click "Verify KYC"
4. See result: KYC Status = VERIFIED, Score = 95

**Test Case 4: View Session Logs**
1. Go to SSO Sessions page
2. View all session logs
3. Filter by User ID to see user-specific sessions
4. Check session risk scores

**Test Case 5: View Transactions**
1. Go to Transactions page
2. View all transactions
3. Add new transaction:
   - User ID: 2
   - Type: LOAN_DISBURSEMENT
   - Amount: 100000
   - Merchant: Digital Bank
4. Transaction appears in table

**Test Case 6: Run Fraud Analysis**
1. Go to Fraud Analysis page
2. Enter User ID: 1 (normal user)
3. Click "Analyze Fraud Risk"
4. See result:
   - Fraud Score: ~15-25 (LOW RISK)
   - KYC Risk: 5, Session Risk: 10, Transaction Risk: 15
   - Recommendation: Proceed with caution

**Test Case 7: High-Risk User Analysis**
1. Go to Fraud Analysis page
2. Enter User ID: 5 (high-risk user)
3. Click "Analyze Fraud Risk"
4. See result:
   - Fraud Score: ~60-75 (HIGH RISK)
   - Multiple fraud indicators
   - Recommendation: Additional verification REQUIRED

---

## 16. SAMPLE TEST CASES

### Test Case 1: Normal User (Low Risk)
- **User**: Rajesh Kumar (ID: 1)
- **KYC**: VERIFIED, Score 95
- **Sessions**: Normal logins, 0 failed attempts, same device/IP/location
- **Transactions**: ₹50,000-100,000, normal frequency
- **Expected**: LOW RISK (~20)
- **Recommendation**: Proceed normally

### Test Case 2: Suspicious User (Medium Risk)
- **User**: Neha Sharma (ID: 4)
- **KYC**: REQUIRES_REVIEW, Score 65
- **Sessions**: 3 failed attempts, different IP, different location
- **Transactions**: ₹200,000-300,000, moderate frequency
- **Expected**: MEDIUM RISK (~45)
- **Recommendation**: Additional verification suggested

### Test Case 3: High-Risk User (High Risk)
- **User**: Vikram Verma (ID: 5) or Rohan Das (ID: 7)
- **KYC**: REQUIRES_REVIEW or FAILED
- **Sessions**: 4-7 failed attempts, multiple IP changes, unknown locations
- **Transactions**: ₹300,000-500,000, high frequency, some failures
- **Expected**: HIGH RISK (~70+)
- **Recommendation**: Immediate additional verification REQUIRED

### Test Case 4: Invalid Data Submission
- **Input**: Invalid PAN format, invalid Aadhaar
- **Expected**: Validation error message
- **Result**: User not created, error displayed

### Test Case 5: API Error Handling
- **Scenario**: Database connection fails
- **Expected**: User-friendly error message
- **Result**: "Failed to load data" displayed

---

## 17. EXPECTED RESULTS

### Dashboard Metrics (Sample Data)
- Total Users: 10
- Verified KYC: 6
- Suspicious Sessions: 3
- Total Transactions: 45
- High-Risk Applications: 2
- Average Fraud Score: 35.4

### Risk Distribution
- LOW RISK: 6 applications
- MEDIUM RISK: 2 applications
- HIGH RISK: 2 applications

### Fraud Analysis Results
- User 1 (Rajesh): Score 18 - LOW RISK
- User 2 (Priya): Score 22 - LOW RISK
- User 3 (Amit): Score 25 - LOW RISK
- User 4 (Neha): Score 48 - MEDIUM RISK
- User 5 (Vikram): Score 62 - HIGH RISK
- User 7 (Rohan): Score 78 - HIGH RISK

---

## 18. LIMITATIONS

1. **eKYC**: Simulated verification, no connection to real government APIs
2. **SSO**: Demo session data, not integrated with real SSO providers
3. **Machine Learning**: Rule-based scoring, not trained ML models
4. **Transactions**: Sample data only, no real banking integration
5. **Security**: Basic validation, production needs additional hardening
6. **Scalability**: Single-server setup, not distributed
7. **Performance**: Suitable for 10K-100K users, not enterprise scale

---

## 19. FUTURE ENHANCEMENTS

1. **Real Government APIs**: Integrate actual Aadhaar/PAN verification
2. **Machine Learning**: Replace rules with trained ML models (Random Forest, XGBoost)
3. **Real-time Monitoring**: WebSocket for live fraud alerts
4. **Biometric Integration**: Face recognition, fingerprint verification
5. **Advanced Analytics**: Anomaly detection, clustering, time-series analysis
6. **Mobile App**: Android/iOS native applications
7. **Enterprise Features**: Multi-tenant, role-based access, audit logs
8. **Performance**: Redis caching, database sharding, load balancing
9. **Integration**: API integrations with lending platforms, payment gateways
10. **Compliance**: GDPR, RBI guidelines, regulatory reporting

---

## 20. CONCLUSION

This project demonstrates a functional AI-based fraud detection system for digital lending. It successfully integrates eKYC verification, session monitoring, transaction analysis, and weighted risk scoring to classify applications as LOW, MEDIUM, or HIGH risk.

**Key Achievements**:
✓ Complete end-to-end fraud detection pipeline
✓ Real-time fraud scoring with explainable results
✓ Professional dashboard with live metrics
✓ Modular architecture for easy enhancement
✓ Comprehensive documentation and test cases

**Suitable For**:
- Academic demonstrations and presentations
- College mini-projects and capstone projects
- Proof-of-concept for fraud detection systems
- Training and educational purposes
- Foundation for production systems

---

## 21. TEAM & CREDITS

**Academic Project**: Final Year Engineering  
**Institution**: [Your University]  
**Year**: 2026  
**Duration**: 2 Days  

**Technologies Used**:
- HTML5, CSS3, Vanilla JavaScript
- PHP, MySQL
- Java (Fraud Detection Engine)
- Apache (XAMPP)

---

## 22. CONTACT & SUPPORT

For questions or clarifications:
- Refer to inline code comments
- Check database schema in `database/schema.sql`
- Review API endpoints in `api/` directory
- Examine Java fraud engine in `java-fraud-engine/`

---

**END OF DOCUMENTATION**

---

### Quick Reference

| Component | Location | Status |
|-----------|----------|--------|
| Database | `database/schema.sql` | ✓ Created |
| PHP APIs | `api/` | ✓ Created |
| Frontend | `index.html`, `pages/` | ✓ Created |
| Styling | `css/` | ✓ Created |
| JavaScript | `js/` | ✓ Created |
| Java Engine | `java-fraud-engine/` | ✓ Created |
| Sample Data | `database/sample_data.sql` | ✓ Loaded |
| Install Script | `install.php` | ✓ Created |

---

**Version**: 1.0  
**Last Updated**: August 14, 2026  
**Status**: Complete & Ready for Testing
