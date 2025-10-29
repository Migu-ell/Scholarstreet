# Data Flow Diagrams (DFD) - ScholarStreet System

## Quick Reference - System Overview

### 📋 Level 0 Components:
- **1 Main System**: ScholarStreet (Center)
- **5 External Entities**: Admin/Staff, Scholar, Email Provider (SendGrid), SMS Provider (Semaphore/Movider), Geocoding API (OpenStreetMap)
- **Key Feature**: Centralized scholarship management with multi-channel notifications and location tracking

### 📊 Level 1 Components:
- **9 Processes**: Authentication (1.0), Scholar Mgmt (2.0), Notification Mgmt (3.0), Email (4.0), SMS (5.0), OTP (6.0), Account Settings (7.0), Analytics (8.0), Location Services (9.0)
- **4 Data Stores**: Users (D1), Scholars (D2), Notifications (D3), OTP (D4)
- **Key Features**: 
  - Multi-provider SMS with automatic fallback (Semaphore → Movider)
  - Automatic address geocoding via OpenStreetMap API
  - Geographic analytics and distance calculations

---

## Level 0 DFD (Context Diagram)

```
                    Login Credentials, Scholar Data,
                    Notification Messages, Settings
                    ┌─────────────────────────────────┐
                    │                                 │
                    ▼                                 │
        ┌───────────────────────┐                    │
        │                       │  Scholar Records,  │
        │    ADMIN/STAFF        │  Analytics,        │
        │                       │  Notification      │
        └───────────────────────┘  History, Reports  │
                    │                                 │
                    │                                 │
                    └─────────────────────────────────┘
                                  │
                                  │
                    ┌─────────────▼──────────────┐
                    │                             │
                    │          0                  │
                    │                             │
                    │   SCHOLARSTREET:            │
                    │   Scholarship Management    │
                    │   System with Enhanced      │
                    │   Notification Services     │
                    │   & Location Tracking       │
                    │                             │
                    └──────────┬──────────────────┘
                               │
                ┌──────────────┼─────────────┬─────────────┐
                │              │             │             │
                │              │             │             │
                ▼              ▼             ▼             ▼
    ┌─────────────────┐  ┌────────────┐  ┌──────────┐  ┌──────────────┐
    │  EMAIL          │  │  SMS       │  │ GEOCODING│  │  SCHOLAR     │
    │  PROVIDER       │  │  PROVIDER  │  │   API    │  │              │
    │  (SendGrid)     │  │ (Semaphore/│  │(OpenStreet│ │              │
    │                 │  │  Movider)  │  │   Map)   │  │              │
    └─────────────────┘  └────────────┘  └──────────┘  └──────────────┘
         ▲     │              ▲     │        ▲    │          │
         │     │              │     │        │    │          │
         │     ▼              │     ▼        │    ▼          ▼
    Email    Delivery    SMS      Delivery  Address  Lat/Long  Email/SMS
    Messages Status      Messages Status    Data   Coordinates Notifications
                                                                                                                              

    Data Flows:
    → To System: Login, Scholar Info, Notification Content, Export Requests
    ← From System: Records, Analytics, History, Status Updates
    ↔ SMS Provider: Messages, Status, Balance Info, Message IDs
    ↔ Email Provider: Messages, Delivery Confirmation
    ↔ Geocoding API: Address → Coordinates, Region, City, Province
    → To Scholar: Notifications (Email/SMS), Updates
```

### External Entities:
1. **Admin/Staff** - System administrators who manage scholars and send notifications
2. **Scholar** - Scholarship recipients who receive notifications
3. **SMS Provider** - External SMS service (Semaphore/Movider) for text notifications
4. **Email Provider** - External email service (SendGrid) for email notifications
5. **Geocoding API** - OpenStreetMap Nominatim API for address-to-coordinates conversion

### Main Process:
**0. ScholarStreet: Scholarship Management System with Notification Services & Location Tracking**

### Data Flows:

**From Admin/Staff to System:**
- Login credentials
- Scholar information (add/edit/delete)
- Notification messages (email/SMS)
- Account settings updates
- Export requests

**From System to Admin/Staff:**
- Scholar records and reports
- Analytics dashboard
- Notification history
- SMS balance status
- Exported data files (Excel/PDF)
- OTP codes (via SMS)

**From System to Scholar:**
- Email notifications
- SMS notifications
- Scholarship updates

**From Scholar to System:**
- Scholar data updates (via Admin)

**From System to SMS Provider:**
- SMS messages
- Phone numbers

**From SMS Provider to System:**
- Delivery status
- Message ID
- Balance information

**From System to Email Provider:**
- Email messages
- Recipient addresses

**From Email Provider to System:**
- Delivery confirmation
- Status codes

**From System to Geocoding API:**
- Scholar address (street, city, province)

**From Geocoding API to System:**
- Latitude and longitude coordinates
- Region, city, province data
- Full address components

---

## Level 1 DFD (Major Processes)

```
┌─────────────┐                                                    ┌─────────────┐
│ ADMIN/STAFF │                                                    │   SCHOLAR   │
└──────┬──────┘                                                    └──────▲──────┘
       │                                                                  │
       │ Login/Register                                                  │
       │                                                                  │
       ▼                                                                  │
  ┌─────────────────┐        Store User                                 │
  │      1.0        │         Account           ┌────────────────┐      │
  │      USER       ├────────────────────────►  │  D1: USER      │      │
  │ AUTHENTICATION  │                           │  DATABASE      │      │
  └────────┬────────┘                           └────────────────┘      │
           │                                                             │
           │ Auth Success                                                │
           │                                                             │
           ▼                                                             │
  ┌─────────────────┐        Store/Update       ┌────────────────┐      │
  │      2.0        │        Scholar Data        │  D2: SCHOLAR   │      │
  │    SCHOLAR      ├───────────────────────────►│  DATABASE      │      │
  │   MANAGEMENT    │◄───────────────────────────┤                │      │
  └────────┬────────┘        Read Scholars      └───────┬────────┘      │
           │                                            │                │
           │ Address Data                               │                │
           │                                            │                │
           ▼                                            │                │
  ┌─────────────────┐        Request Geocoding         │                │
  │      9.0        │──────────────────────────┐        │                │
  │   LOCATION      │                          │        │                │
  │   SERVICES &    │◄─────────────────────────┘        │                │
  │   GEOCODING     │  Lat/Long, Region, City          │                │
  └────────┬────────┘                                   │                │
           │                                            │                │
           │ Send Address                               │                │
           ▼                                            │                │
  ┌─────────────────┐                                   │                │
  │   GEOCODING     │                                   │                │
  │      API        │                                   │                │
  │  (OpenStreetMap)│                                   │                │
  └────────┬────────┘                                   │                │
           │                                            │                │
           │ Return Coordinates                         │                │
           │                                            │                │
           │ Scholar List                               │ Read           │
           │                                            │ Scholar        │
           ▼                                            │ Data           │
  ┌─────────────────┐                                   │                │
  │      3.0        │◄──────────────────────────────────┘                │
  │  NOTIFICATION   │                                                    │
  │   MANAGEMENT    │        Store History       ┌────────────────┐      │
  └────┬───┬────┬───┘──────────────────────────► │  D3: NOTIF     │      │
       │   │    │                                │  DATABASE      │      │
       │   │    │                                └────────────────┘      │
       │   │    │                                                        │
       │   │    └────────────────────┐                                   │
       │   │                         │                                   │
       │   │                         ▼                                   │
       │   │                    ┌─────────────────┐                      │
       │   │                    │      4.0        │                      │
       │   │                    │      EMAIL      │                      │
       │   │                    │     SYSTEM      │                      │
       │   │                    └────────┬────────┘                      │
       │   │                             │                               │
       │   │                             │ Send Email                    │
       │   │                             ▼                               │
       │   │                    ┌─────────────────┐                      │
       │   │                    │  EMAIL PROVIDER │                      │
       │   │                    │   (SendGrid)    │                      │
       │   │                    └─────────────────┘                      │
       │   │                                                             │
       │   │                                                             │
       │   └────────────────────┐                                        │
       │                        │                                        │
       │                        ▼                                        │
       │               ┌─────────────────┐                               │
       │               │      5.0        │                               │
       │               │      SMS        │                               │
       │               │     SYSTEM      │───────────────────────────────┤
       │               │  (Multi-Provider│    SMS Notifications          │
       │               │   + Fallback)   │                               │
       │               └────────┬────────┘                               │
       │                        │                                        │
       │                        │ Send SMS                               │
       │                        │ (Auto Fallback)                        │
       │                        ▼                                        │
       │               ┌─────────────────┐                               │
       │               │  SMS PROVIDER   │                               │
       │               │  Semaphore/     │                               │
       │               │  Movider        │                               │
       │               └─────────────────┘                               │
       │                                                                 │
       │ Settings Update                                                 │
       │                                                                 │
       ▼                                                                 │
  ┌─────────────────┐        Request OTP         ┌─────────────────┐    │
  │      7.0        │──────────────────────────►  │      6.0        │    │
  │    ACCOUNT      │◄──────────────────────────  │      OTP        │    │
  │    SETTINGS     │        Verify OTP           │    SECURITY     │    │
  │   MANAGEMENT    │                             │     SYSTEM      │    │
  └────────┬────────┘                             └────────┬────────┘    │
           │                                               │             │
           │ Update User                   Store/Verify   │             │
           │                                  OTP Code     │             │
           ▼                                               ▼             │
  ┌────────────────┐                            ┌────────────────┐      │
  │  D1: USER      │                            │  D4: OTP       │      │
  │  DATABASE      │                            │  DATABASE      │      │
  └────────────────┘                            └────────────────┘      │
                                                         │             │
           ┌─────────────────────────────────────────────┘             │
           │ Generate & Send OTP via SMS                               │
           └───────────────────────────────────────────────────────────┘
           
  ┌─────────────────┐        Read Data          ┌────────────────┐
  │      8.0        │◄───────────────────────────│  D2: SCHOLAR   │
  │   ANALYTICS &   │                            │  DATABASE      │
  │    REPORTING    │                            └────────────────┘
  │ (with Location  │                            ┌────────────────┐
  │   Analytics)    │◄───────────────────────────│  D3: NOTIF     │
  └────────┬────────┘  Read Notification Data    │  DATABASE      │
           │                                     └────────────────┘
           │ Analytics Dashboard,
           │ Excel/PDF Exports,
           │ Geographic Reports
           ▼
      ┌─────────────┐
      │ ADMIN/STAFF │
      └─────────────┘
```

### Data Stores:
- **D1: USER DATABASE** - Stores admin/staff account information
- **D2: SCHOLAR DATABASE** - Stores scholar profiles and scholarship details
- **D3: NOTIFICATION DATABASE** - Stores notification history and delivery status
- **D4: OTP DATABASE** - Stores OTP codes for verification

### Processes:

#### **1.0 USER AUTHENTICATION**
**Input:** Registration details & login credentials (from Admin/Staff)
**Output:** 
- Store user account (to D1: USER DATABASE)
- Authentication status (to Admin/Staff)

#### **2.0 SCHOLAR MANAGEMENT**
**Input:** 
- Scholar details (from Admin/Staff)
- Scholarship type selection
- Location data (address/coordinates)
**Output:**
- Store/update scholar records (to D2: SCHOLAR DATABASE)
- Scholar list (to Admin/Staff)
**Data Store Access:**
- Read/Write D2: SCHOLAR DATABASE

#### **3.0 NOTIFICATION MANAGEMENT**
**Input:**
- Message content and recipients (from Admin/Staff)
- Scholar data (from D2: SCHOLAR DATABASE)
- Notification type (email/SMS)
**Output:**
- Notification request (to Process 4.0 EMAIL SYSTEM and Process 5.0 SMS SYSTEM)
- Store notification history (to D3: NOTIFICATION DATABASE)
**Data Store Access:**
- Read D2: SCHOLAR DATABASE
- Write D3: NOTIFICATION DATABASE

#### **4.0 EMAIL SYSTEM**
**Input:**
- Email content and recipients (from Process 3.0)
**Output:**
- Send email (to Email Provider/SendGrid)
- Delivery status (to Process 3.0)
- Update notification status (to D3: NOTIFICATION DATABASE)
**External Interaction:**
- Sends emails via SendGrid
- Receives delivery confirmation

#### **5.0 SMS SYSTEM**
**Input:**
- SMS content and phone numbers (from Process 3.0)
- Provider selection (Semaphore/Movider)
**Output:**
- Send SMS (to SMS Provider)
- Delivery status (to Process 3.0)
- Update notification status (to D3: NOTIFICATION DATABASE)
- Balance information (to Admin/Staff)
**External Interaction:**
- Sends SMS via Semaphore or Movider
- Automatic fallback on failure
- Receives message ID and delivery status

#### **6.0 OTP SECURITY SYSTEM**
**Input:**
- Phone number (from Admin/Staff via Process 7.0)
**Output:**
- Generate and send OTP (to Process 5.0 SMS SYSTEM)
- Store OTP code (to D4: OTP DATABASE)
- Verification result (to Process 7.0)
**Data Store Access:**
- Write D4: OTP DATABASE
- Read/Verify D4: OTP DATABASE

#### **7.0 ACCOUNT SETTINGS MANAGEMENT**
**Input:**
- Account update requests (from Admin/Staff)
- OTP verification (from Process 6.0)
**Output:**
- Update user account (to D1: USER DATABASE)
- Request OTP (to Process 6.0)
- Confirmation (to Admin/Staff)
**Data Store Access:**
- Read/Write D1: USER DATABASE

#### **8.0 ANALYTICS & REPORTING**
**Input:**
- Scholar data (from D2: SCHOLAR DATABASE)
- Notification data (from D3: NOTIFICATION DATABASE)
- Export request (from Admin/Staff)
**Output:**
- Analytics dashboard with location maps (to Admin/Staff)
- Exported files - Excel/PDF with geographic data (to Admin/Staff)
- Regional statistics and charts
**Data Store Access:**
- Read D2: SCHOLAR DATABASE
- Read D3: NOTIFICATION DATABASE

#### **9.0 LOCATION SERVICES & GEOCODING**
**Input:**
- Scholar address data (from Process 2.0 SCHOLAR MANAGEMENT)
- Address string (street, city, province)
**Output:**
- Latitude and longitude coordinates (to Process 2.0)
- Region, city, province data (to Process 2.0)
- Geographic analysis results (to Process 8.0)
**External Interaction:**
- Sends address to OpenStreetMap Nominatim API
- Receives geocoded coordinates and address components
- Performs distance calculations (Haversine formula)
- Groups scholars by geographic regions
**Key Functions:**
- Automatic address geocoding when scholar is added/updated
- Calculate distance between two coordinates
- Find scholars within radius of a location
- Regional distribution analysis

---

## Detailed Data Flows (Level 1)

### Between Admin/Staff and Processes:
1. **Admin/Staff → 1.0 USER AUTHENTICATION**
   - Login credentials
   - Registration details

2. **1.0 USER AUTHENTICATION → Admin/Staff**
   - Authentication status
   - Access granted/denied

3. **Admin/Staff → 2.0 SCHOLAR MANAGEMENT**
   - Add/edit/delete scholar
   - Scholarship type selection
   - Scholar location data

4. **2.0 SCHOLAR MANAGEMENT → Admin/Staff**
   - Scholar list
   - Scholar profile details
   - Update confirmation

5. **Admin/Staff → 3.0 NOTIFICATION MANAGEMENT**
   - Compose notification
   - Select recipients (all/by scholarship type/custom)
   - Choose delivery method (email/SMS)

6. **3.0 NOTIFICATION MANAGEMENT → Admin/Staff**
   - Notification sent confirmation
   - Delivery statistics
   - Notification history

7. **Admin/Staff → 7.0 ACCOUNT SETTINGS MANAGEMENT**
   - Email update request
   - Phone number update
   - Password change request
   - Username change request

8. **7.0 ACCOUNT SETTINGS MANAGEMENT → Admin/Staff**
   - OTP verification prompt
   - Update confirmation

9. **Admin/Staff → 8.0 ANALYTICS & REPORTING**
   - Request analytics dashboard
   - Export data request

10. **8.0 ANALYTICS & REPORTING → Admin/Staff**
    - Analytics dashboard
    - Excel/PDF exports
    - Statistics and charts

### Between Processes:
1. **3.0 NOTIFICATION MANAGEMENT → 4.0 EMAIL SYSTEM**
   - Email content
   - Recipient email addresses
   - Subject line

2. **4.0 EMAIL SYSTEM → 3.0 NOTIFICATION MANAGEMENT**
   - Email delivery status
   - Success/failure count

3. **3.0 NOTIFICATION MANAGEMENT → 5.0 SMS SYSTEM**
   - SMS message content
   - Recipient phone numbers
   - Recipient IDs

4. **5.0 SMS SYSTEM → 3.0 NOTIFICATION MANAGEMENT**
   - SMS delivery status
   - Message IDs
   - Success/failure count
   - Provider used

5. **7.0 ACCOUNT SETTINGS MANAGEMENT → 6.0 OTP SECURITY SYSTEM**
   - Generate OTP request
   - Phone number

6. **6.0 OTP SECURITY SYSTEM → 7.0 ACCOUNT SETTINGS MANAGEMENT**
   - OTP verification result
   - Valid/invalid status

7. **6.0 OTP SECURITY SYSTEM → 5.0 SMS SYSTEM**
   - OTP code
   - Phone number

8. **2.0 SCHOLAR MANAGEMENT → 9.0 LOCATION SERVICES & GEOCODING**
   - Scholar address (street, city, province)
   - Geocoding request

9. **9.0 LOCATION SERVICES & GEOCODING → 2.0 SCHOLAR MANAGEMENT**
   - Latitude and longitude
   - Region, city, province data
   - Geocoding success/failure status

10. **8.0 ANALYTICS & REPORTING ← 9.0 LOCATION SERVICES & GEOCODING**
    - Geographic distribution data
    - Regional groupings
    - Distance calculations
    - Nearby scholars analysis

### Between Processes and Data Stores:
1. **1.0 USER AUTHENTICATION ↔ D1: USER DATABASE**
   - Store new user account
   - Verify login credentials

2. **2.0 SCHOLAR MANAGEMENT ↔ D2: SCHOLAR DATABASE**
   - Store/update scholar records
   - Retrieve scholar list
   - Search scholars

3. **3.0 NOTIFICATION MANAGEMENT ↔ D2: SCHOLAR DATABASE**
   - Retrieve recipient phone numbers
   - Retrieve recipient emails
   - Filter by scholarship type

4. **3.0 NOTIFICATION MANAGEMENT ↔ D3: NOTIFICATION DATABASE**
   - Store notification history
   - Store recipient list
   - Update delivery status

5. **4.0 EMAIL SYSTEM → D3: NOTIFICATION DATABASE**
   - Update email delivery status

6. **5.0 SMS SYSTEM → D3: NOTIFICATION DATABASE**
   - Update SMS delivery status
   - Store message IDs

7. **6.0 OTP SECURITY SYSTEM ↔ D4: OTP DATABASE**
   - Store generated OTP code
   - Verify OTP code
   - Check expiration

8. **7.0 ACCOUNT SETTINGS MANAGEMENT ↔ D1: USER DATABASE**
   - Update email address
   - Update phone number
   - Update password
   - Update username

9. **8.0 ANALYTICS & REPORTING ← D2: SCHOLAR DATABASE**
   - Read scholar statistics
   - Read scholarship type distribution
   - Read location data

10. **8.0 ANALYTICS & REPORTING ← D3: NOTIFICATION DATABASE**
    - Read notification history
    - Read delivery statistics

### Between Processes and External Entities:
1. **4.0 EMAIL SYSTEM ↔ Email Provider (SendGrid)**
   - Send email via API
   - Receive delivery confirmation
   - Receive status codes

2. **5.0 SMS SYSTEM ↔ SMS Provider (Semaphore/Movider)**
   - Send SMS via API
   - Receive message ID
   - Receive delivery status
   - Check remaining balance
   - Automatic provider fallback

3. **5.0 SMS SYSTEM → Scholar**
   - SMS notifications
   - OTP codes

4. **9.0 LOCATION SERVICES & GEOCODING ↔ Geocoding API (OpenStreetMap)**
   - Send address query (with Philippines country code)
   - Receive latitude/longitude coordinates
   - Receive address components (region, city, province)
   - Receive display name and full location details

---

## Key Features Highlighted in DFD:

### Multi-Provider SMS System:
- Process 5.0 includes automatic fallback logic
- Tries Semaphore first, falls back to Movider on failure
- Tracks which provider was used for each message

### OTP Security:
- Process 6.0 handles OTP generation and verification
- Used for phone number verification and password resets
- Stores OTP with expiration in D4

### Location Services & Geocoding (Third API Integration):
- Process 9.0 handles all location-related functionality
- Automatic geocoding when scholar address is entered
- Uses OpenStreetMap Nominatim API (free, no API key required)
- Converts addresses to precise coordinates (latitude/longitude)
- Extracts region, city, and province data
- Calculates distances using Haversine formula
- Groups scholars by geographic regions
- Enables location-based analytics and filtering
- Supports finding scholars within a radius
- Powers the location analytics dashboard

### Notification Filtering:
- Process 3.0 can filter recipients by:
  - All scholars
  - Active scholars only
  - Graduated scholars
  - By scholarship type
  - Custom selection

### Data Export:
- Process 8.0 generates Excel and PDF exports
- Includes scholar data and analytics
- Supports location-based reports with coordinates
- Geographic distribution visualizations

---

## Database Schemas Referenced:

### D1: USER DATABASE
- id, name, email, password, phone_number, created_at, updated_at

### D2: SCHOLAR DATABASE
- id, first_name, last_name, email, contact_number, scholarship_type, status
- scholarship_amount, address, city, province, latitude, longitude
- created_at, updated_at

### D3: NOTIFICATION DATABASE
- id, type (email/SMS), subject, message, recipients (JSON)
- status, sent_at, created_at, updated_at

### D4: OTP DATABASE
- id, phone_number, otp_code, expires_at, verified_at, created_at

---

## Notes for Drawing the Diagrams:

### Symbols to Use:
- **Rectangle** = External Entity (Admin/Staff, Scholar, SMS Provider, Email Provider)
- **Rounded Rectangle/Circle** = Process (numbered 1.0, 2.0, etc.)
- **Open Rectangle** = Data Store (D1, D2, D3, D4)
- **Arrow** = Data Flow (labeled with data description)

### Layout Suggestions:

#### Level 0:
- Place "ScholarStreet System" circle in the center
- Position Admin/Staff on the left
- Position Scholar on the right
- Position SMS Provider and Email Provider at the bottom
- Draw arrows showing all data flows with labels

#### Level 1:
- Arrange processes in logical workflow order (left to right or top to bottom)
- Group related processes together
- Place data stores at the bottom or sides
- Show external entities at the edges
- Use clear labels for all data flows
- Consider using different colors for different types of flows

---

## Usage:
Use these specifications to draw professional DFD diagrams using tools like:
- Microsoft Visio
- Lucidchart
- Draw.io (diagrams.net)
- PowerPoint with SmartArt
- Hand-drawn on paper

Make sure to follow DFD conventions and keep the diagrams clean and readable!
