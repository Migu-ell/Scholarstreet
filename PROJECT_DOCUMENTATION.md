# ScholarStreet - Scholarship Management System
## Complete Project Documentation

---

## INTRODUCTION

ScholarStreet is a comprehensive web-based scholarship management system designed to streamline the administration, tracking, and communication processes for scholarship programs. Built using Laravel 12 framework, the system integrates multiple communication channels (Email and SMS) with location tracking capabilities to provide a robust solution for educational institutions managing scholarship recipients.

The system addresses the growing need for efficient scholarship management by automating manual processes, improving communication between administrators and scholars, and providing data-driven insights through advanced analytics and geographic visualization features.

---

## PROJECT CONTEXT

ScholarStreet is a web-based scholarship management platform that enables educational institutions to efficiently manage scholar information, track scholarship distributions, and maintain effective communication with scholarship recipients. The system leverages modern web technologies and integrates three external APIs to provide comprehensive functionality:

1. **Scholar Management** - Complete CRUD operations with automatic location tracking
2. **Multi-Channel Notifications** - Email via SendGrid and SMS via Semaphore/Movider with automatic fallback
3. **Location Analytics** - Geographic distribution analysis using OpenStreetMap geocoding API
4. **Security Features** - OTP-based verification for sensitive account operations
5. **Data Export** - Generate reports in Excel and PDF formats

The platform is designed specifically for educational institutions handling multiple scholarship types including Academic Excellence, Athletic Scholarship, Need-Based Scholarship, Merit Scholarship, STEM Scholarship, Arts Scholarship, and Community Service Scholarship.

---

## PROBLEM STATEMENT

Educational institutions managing scholarship programs face several critical challenges:

1. **Manual Record Keeping** - Traditional paper-based or spreadsheet systems are time-consuming, error-prone, and difficult to maintain as the number of scholars grows. Finding specific scholar information requires extensive manual searching.

2. **Inefficient Communication** - Reaching out to scholars for announcements, reminders, or updates requires sending individual messages through multiple channels, leading to:
   - Time-consuming manual messaging
   - Inconsistent message delivery
   - Difficulty tracking who received notifications
   - No centralized communication history

3. **Lack of Geographic Insights** - Administrators cannot easily visualize where scholars are located, making it difficult to:
   - Identify underserved regions
   - Plan regional scholarship initiatives
   - Understand geographic distribution patterns
   - Calculate distances for event planning

4. **Limited Filtering and Reporting** - Existing systems lack the ability to:
   - Filter scholars by scholarship type or status
   - Generate comprehensive reports
   - Export data for external analysis
   - Track notification delivery status

5. **Security Concerns** - Sensitive operations like phone number updates and password changes lack proper verification mechanisms, risking unauthorized account modifications.

6. **No Notification Reliability** - Single communication provider means if the service is down or fails, administrators have no backup method to reach scholars during critical situations.

These problems result in administrative inefficiency, poor communication, wasted time, and inability to make data-driven decisions about scholarship programs.

---

## PROJECT OBJECTIVES

### General Objective

The main objective of this project is to **design and develop a web-based scholarship management system** that automates scholar record management, enables multi-channel communication, provides geographic analytics, and ensures secure account operations for educational institutions managing scholarship programs.

### Specific Objectives

The system aims to achieve the following **SMART** (Specific, Measurable, Achievable, Relevant, Time-bound) objectives:

1. **Create an online module to enable administrators to manage scholar records**
   - Add, view, edit, and delete scholar information
   - Store scholarship type, amount, status (active/graduated/inactive)
   - Automatically geocode scholar addresses to obtain geographic coordinates
   - Track scholar history and status changes
   - **Measurable**: System successfully performs CRUD operations with 100% data integrity
   - **Time-bound**: Completed by system deployment

2. **Create an online module to enable administrators to send bulk notifications**
   - Compose and send email notifications via SendGrid API
   - Compose and send SMS notifications via Semaphore/Movider API
   - Filter recipients by scholarship type or status
   - Select custom recipients or send to all scholars
   - **Measurable**: System successfully delivers notifications with delivery tracking
   - **Time-bound**: Functional notification system ready before defense

3. **Create an online module with automatic SMS provider fallback mechanism**
   - Primary SMS provider (Semaphore) with custom sender name
   - Automatic fallback to backup provider (Movider) on failure
   - Track which provider was used for each message
   - Display SMS balance and delivery status
   - **Measurable**: System automatically switches providers with 0 downtime
   - **Time-bound**: Multi-provider system tested before defense

4. **Create an online module to enable administrators to view location analytics**
   - Display scholars on geographic distribution dashboard
   - Show regional statistics and scholarship amounts by location
   - Search scholars by city, province, or address
   - Calculate distances between scholars and locations
   - Export location data to Excel/PDF
   - **Measurable**: System displays accurate coordinates for 100% of scholars with addresses
   - **Time-bound**: Location analytics functional by system deployment

5. **Create an online module to enable secure account settings management**
   - Phone number verification via SMS OTP
   - Password change with OTP verification
   - Email update with confirmation
   - Username change with OTP verification
   - **Measurable**: OTP verification successful within 5-minute expiration window
   - **Time-bound**: Security features operational before defense

6. **Create an online module to enable notification history tracking**
   - Store all sent notifications (email and SMS)
   - Display recipient lists and delivery status
   - Track successful vs failed deliveries
   - Filter notification history by type and date
   - **Measurable**: 100% of notifications logged with accurate timestamps
   - **Time-bound**: History tracking active from system launch

7. **Create an online module to enable data export and reporting**
   - Export scholar data to Excel (CSV) format
   - Export scholar data to PDF format
   - Include custom column selection
   - Generate reports with location data and coordinates
   - **Measurable**: Export files generated within 5 seconds for up to 1000 records
   - **Time-bound**: Export functionality ready by deployment

---

## REQUIREMENT ANALYSIS

### Functional Requirements

#### 1. User Authentication and Authorization
- **FR-1.1**: The system shall allow administrators to log in using username/email and password
- **FR-1.2**: The system shall maintain user sessions and redirect to dashboard upon successful login
- **FR-1.3**: The system shall log out users and clear session data
- **FR-1.4**: The system shall restrict access to admin features only to authenticated users

#### 2. Scholar Management
- **FR-2.1**: The system shall allow administrators to add new scholars with the following information:
  - First name, last name, student ID
  - Email address and contact number
  - Scholarship type (from predefined list)
  - Scholarship amount
  - Address (street, city, province)
  - Status (active, graduated, inactive)
- **FR-2.2**: The system shall automatically geocode scholar addresses using OpenStreetMap API to obtain:
  - Latitude and longitude coordinates
  - Region, city, and province data
- **FR-2.3**: The system shall display a list of all scholars with search and filter capabilities
- **FR-2.4**: The system shall allow administrators to view detailed scholar profiles
- **FR-2.5**: The system shall allow administrators to edit scholar information
- **FR-2.6**: The system shall allow administrators to delete scholar records
- **FR-2.7**: The system shall allow administrators to mark scholars as graduated
- **FR-2.8**: The system shall validate all scholar data before saving to database

#### 3. Notification Management (Email)
- **FR-3.1**: The system shall allow administrators to compose email notifications with:
  - Subject line
  - Message body
  - Recipient selection (all/active/graduated/by scholarship type/custom)
- **FR-3.2**: The system shall send emails via SendGrid API
- **FR-3.3**: The system shall track email delivery status (success/failure)
- **FR-3.4**: The system shall store sent emails in notification history
- **FR-3.5**: The system shall display list of recipients for each notification

#### 4. Notification Management (SMS)
- **FR-4.1**: The system shall allow administrators to compose SMS notifications with:
  - Subject line
  - Message body (with character count)
  - Recipient selection (all/active/graduated/by scholarship type/custom)
- **FR-4.2**: The system shall send SMS via Semaphore API as primary provider
- **FR-4.3**: The system shall automatically fallback to Movider API if Semaphore fails
- **FR-4.4**: The system shall track which provider was used for each message
- **FR-4.5**: The system shall display SMS balance for available providers
- **FR-4.6**: The system shall store sent SMS in notification history with delivery status
- **FR-4.7**: The system shall format phone numbers to international format (63...)

#### 5. Location Analytics
- **FR-5.1**: The system shall display scholars grouped by geographic region
- **FR-5.2**: The system shall show statistics:
  - Total scholars with location data
  - Number of different regions represented
  - Total scholarship amount by region
- **FR-5.3**: The system shall display individual scholar coordinates
- **FR-5.4**: The system shall allow searching scholars by city, province, or address
- **FR-5.5**: The system shall calculate distances between scholars using Haversine formula
- **FR-5.6**: The system shall find scholars within a specified radius of a location

#### 6. OTP Security System
- **FR-6.1**: The system shall generate 6-digit OTP codes for verification
- **FR-6.2**: The system shall send OTP via SMS to user's phone number
- **FR-6.3**: The system shall set OTP expiration time (5 minutes)
- **FR-6.4**: The system shall verify OTP codes entered by users
- **FR-6.5**: The system shall mark OTP as used after successful verification
- **FR-6.6**: The system shall prevent reuse of expired or used OTP codes

#### 7. Account Settings Management
- **FR-7.1**: The system shall allow users to update their email address
- **FR-7.2**: The system shall allow users to update their phone number with OTP verification
- **FR-7.3**: The system shall allow users to change password with OTP verification
- **FR-7.4**: The system shall allow users to change username with OTP verification
- **FR-7.5**: The system shall validate all input data before updating

#### 8. Data Export and Reporting
- **FR-8.1**: The system shall export scholar data to Excel (CSV) format
- **FR-8.2**: The system shall export scholar data to PDF format
- **FR-8.3**: The system shall allow custom column selection for exports:
  - Name, Student ID, Email, Phone
  - Scholarship Type, Amount, Status
  - Location (address, city, province)
  - Coordinates (latitude, longitude)
- **FR-8.4**: The system shall include search filters in export results
- **FR-8.5**: The system shall generate exports within 5 seconds

#### 9. Dashboard and Analytics
- **FR-9.1**: The system shall display total scholar count
- **FR-9.2**: The system shall display scholars by status (active/graduated/inactive)
- **FR-9.3**: The system shall display scholars by scholarship type
- **FR-9.4**: The system shall display total scholarship amount distributed
- **FR-9.5**: The system shall display recent scholars (last 5 added)
- **FR-9.6**: The system shall display pending notifications count

---

### Non-Functional Requirements

#### 1. Performance
- **NFR-1.1**: The system shall load pages within 3 seconds under normal network conditions
- **NFR-1.2**: The system shall handle up to 1000 scholar records without performance degradation
- **NFR-1.3**: The system shall send SMS/email notifications within 5 seconds per message
- **NFR-1.4**: The system shall geocode addresses within 3 seconds per request
- **NFR-1.5**: The system shall generate export files within 5 seconds for up to 1000 records

#### 2. Reliability
- **NFR-2.1**: The system shall have 99% uptime during business hours
- **NFR-2.2**: The system shall automatically fallback to backup SMS provider on primary failure
- **NFR-2.3**: The system shall log all errors to Laravel log files for debugging
- **NFR-2.4**: The system shall handle API failures gracefully without crashing
- **NFR-2.5**: The system shall maintain data integrity during concurrent operations

#### 3. Security
- **NFR-3.1**: The system shall hash all passwords using bcrypt algorithm
- **NFR-3.2**: The system shall implement CSRF protection on all forms
- **NFR-3.3**: The system shall validate all user inputs to prevent SQL injection
- **NFR-3.4**: The system shall restrict admin routes to authenticated users only
- **NFR-3.5**: The system shall expire OTP codes after 5 minutes
- **NFR-3.6**: The system shall not expose API keys in client-side code
- **NFR-3.7**: The system shall implement rate limiting on API endpoints

#### 4. Usability
- **NFR-4.1**: The system shall have an intuitive and user-friendly interface
- **NFR-4.2**: The system shall provide clear success/error messages for all operations
- **NFR-4.3**: The system shall display loading indicators during API calls
- **NFR-4.4**: The system shall be responsive and work on desktop, tablet, and mobile devices
- **NFR-4.5**: The system shall use consistent color scheme and typography
- **NFR-4.6**: The system shall provide helpful tooltips and instructions
- **NFR-4.7**: The system shall display character count for SMS messages

#### 5. Maintainability
- **NFR-5.1**: The system shall follow Laravel 12 framework conventions
- **NFR-5.2**: The system shall use MVC (Model-View-Controller) architecture
- **NFR-5.3**: The system shall have modular code structure with separate services
- **NFR-5.4**: The system shall include inline code comments for complex logic
- **NFR-5.5**: The system shall follow PSR coding standards
- **NFR-5.6**: The system shall use descriptive variable and function names
- **NFR-5.7**: The system shall include comprehensive documentation files

#### 6. Scalability
- **NFR-6.1**: The system shall support adding new scholarship types without code changes
- **NFR-6.2**: The system shall support adding new SMS providers with minimal code changes
- **NFR-6.3**: The system shall use database indexing for fast queries on large datasets
- **NFR-6.4**: The system shall optimize database queries to prevent N+1 problems
- **NFR-6.5**: The system shall cache frequently accessed data

#### 7. Compatibility
- **NFR-7.1**: The system shall work on PHP 8.1 or higher
- **NFR-7.2**: The system shall work on MySQL 5.7 or higher
- **NFR-7.3**: The system shall work on modern browsers (Chrome, Firefox, Edge, Safari)
- **NFR-7.4**: The system shall be compatible with XAMPP/WAMP/LAMP stack
- **NFR-7.5**: The system shall work on Windows, macOS, and Linux operating systems

#### 8. Data Integrity
- **NFR-8.1**: The system shall validate email format before saving
- **NFR-8.2**: The system shall validate phone number format (Philippines: 09XX or 639XX)
- **NFR-8.3**: The system shall prevent duplicate student IDs
- **NFR-8.4**: The system shall use database transactions for critical operations
- **NFR-8.5**: The system shall implement foreign key constraints where applicable
- **NFR-8.6**: The system shall backup notification recipients as JSON in database

#### 9. API Integration
- **NFR-9.1**: The system shall handle SendGrid API rate limits gracefully
- **NFR-9.2**: The system shall handle SMS provider API failures without data loss
- **NFR-9.3**: The system shall respect OpenStreetMap API usage policy (1 request/second)
- **NFR-9.4**: The system shall log all API requests and responses for debugging
- **NFR-9.5**: The system shall timeout API requests after 30 seconds

#### 10. Documentation
- **NFR-10.1**: The system shall include README with setup instructions
- **NFR-10.2**: The system shall include SMS provider configuration guide
- **NFR-10.3**: The system shall include team setup guide for collaboration
- **NFR-10.4**: The system shall include API integration documentation
- **NFR-10.5**: The system shall include DFD diagrams (Level 0 and Level 1)
- **NFR-10.6**: The system shall include database schema documentation

---

## SYSTEM FEATURES SUMMARY

### Core Features
✅ Scholar CRUD operations with automatic geocoding  
✅ Multi-provider SMS with automatic fallback (Semaphore → Movider)  
✅ Email notifications via SendGrid  
✅ OTP security for sensitive operations  
✅ Location analytics with OpenStreetMap integration  
✅ Notification history with delivery tracking  
✅ Data export (Excel/PDF)  
✅ Dashboard with statistics and charts  
✅ Responsive design for all devices  

### Technical Implementation
- **Framework**: Laravel 12.31.1
- **Database**: MySQL
- **Frontend**: Blade templates, Tailwind CSS
- **APIs**: SendGrid, Semaphore, Movider, OpenStreetMap
- **Security**: Bcrypt, CSRF protection, OTP verification
- **Architecture**: MVC pattern with Service layer

---

## SUCCESS CRITERIA

The project will be considered successful when:

1. ✅ All CRUD operations work without errors
2. ✅ SMS automatically falls back to Movider when Semaphore fails
3. ✅ Email notifications deliver successfully via SendGrid
4. ✅ Scholar addresses geocode correctly to coordinates
5. ✅ Location analytics display accurate geographic distribution
6. ✅ OTP verification works within 5-minute window
7. ✅ Export files generate in Excel and PDF format
8. ✅ System passes defense demonstration
9. ✅ Documentation is complete and accurate
10. ✅ Code is clean, commented, and follows Laravel conventions

---

**Document Version**: 1.0  
**Last Updated**: October 24, 2025  
**Project**: ScholarStreet - Scholarship Management System  
**Team**: [Your Team Name]  
**Course**: [Your Course Code]  
