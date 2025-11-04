# Data Flow Diagram (DFD) Level 1
## M.C DENTAL CLINIC Appointment Management System

---

## 📊 System Overview

This DFD Level 1 represents the high-level data flows and processes within the M.C DENTAL CLINIC Appointment Management System. It shows how data moves between external entities, processes, and data stores.

---

## 🔵 External Entities

1. **Patient** - End users who book appointments and manage their accounts
2. **Staff** - Clinic staff members who manage appointments and schedules
3. **Admin** - System administrators who manage all system entities
4. **Doctor** - Dentists who provide services (external entity, though managed in system)

---

## 🔄 Level 1 Processes

### 1.0 User Authentication & Registration
- **Handles:** Login, registration, password recovery
- **Inputs:** Credentials, registration data
- **Outputs:** Authentication tokens, user session data
- **Data Stores:** D1 (Users), D2 (Patients)

### 2.0 Appointment Management
- **Handles:** Create, read, update, delete, and status management of appointments
- **Inputs:** Appointment requests, status changes
- **Outputs:** Appointment confirmations, appointment lists
- **Data Stores:** D3 (Appointments), D1 (Users), D2 (Patients), D4 (Doctors), D5 (Services)

### 3.0 Patient Management
- **Handles:** Patient profile management, patient records
- **Inputs:** Patient information, profile updates
- **Outputs:** Patient profiles, patient lists
- **Data Stores:** D2 (Patients), D7 (Medical History), D8 (Session Images)

### 4.0 Staff Management
- **Handles:** Create, update, delete staff accounts
- **Inputs:** Staff information, credentials
- **Outputs:** Staff accounts, staff lists
- **Data Stores:** D1 (Users)

### 5.0 Doctor Management
- **Handles:** Create, update, delete doctor profiles
- **Inputs:** Doctor information, availability status
- **Outputs:** Doctor profiles, doctor lists
- **Data Stores:** D4 (Doctors), D6 (Schedules)

### 6.0 Service Management
- **Handles:** Create, update, delete dental services
- **Inputs:** Service information, pricing
- **Outputs:** Service catalogs, service details
- **Data Stores:** D5 (Services)

### 7.0 Schedule Management
- **Handles:** Doctor schedule creation and management
- **Inputs:** Schedule data, availability
- **Outputs:** Available time slots, schedule lists
- **Data Stores:** D6 (Schedules), D4 (Doctors)

### 8.0 Clinic Schedule Management
- **Handles:** Clinic operating hours management
- **Inputs:** Operating hours, day settings
- **Outputs:** Clinic schedule information
- **Data Stores:** D10 (Clinic Schedule)

### 9.0 Medical History Management
- **Handles:** Medical records, treatment history
- **Inputs:** Medical history entries, treatment notes
- **Outputs:** Patient medical records
- **Data Stores:** D7 (Medical History), D2 (Patients), D4 (Doctors), D5 (Services)

### 10.0 Session Images Management
- **Handles:** Treatment session photos/documentation
- **Inputs:** Image files, session metadata
- **Outputs:** Session image records
- **Data Stores:** D8 (Session Images), D2 (Patients)

### 11.0 Promotions Management
- **Handles:** Promotional offers and discounts
- **Inputs:** Promotion details, pricing
- **Outputs:** Active promotions list
- **Data Stores:** D9 (Promotions)

### 12.0 Reports & Analytics
- **Handles:** System statistics, appointment reports
- **Inputs:** Query requests
- **Outputs:** Reports, analytics data
- **Data Stores:** D3 (Appointments), D2 (Patients), D4 (Doctors), D5 (Services)

### 13.0 Audit Log Management
- **Handles:** System activity logging
- **Inputs:** Activity events
- **Outputs:** Audit log entries
- **Data Stores:** D11 (Audit Log)

---

## 💾 Data Stores

- **D1: Users Database** - Stores admin and staff user accounts
- **D2: Patients Database** - Stores patient accounts and profiles
- **D3: Appointments Database** - Stores all appointment records
- **D4: Doctors Database** - Stores doctor profiles and information
- **D5: Services Database** - Stores dental services catalog
- **D6: Schedules Database** - Stores doctor availability schedules
- **D7: Medical History Database** - Stores patient medical records
- **D8: Session Images Database** - Stores treatment session photos
- **D9: Promotions Database** - Stores promotional offers
- **D10: Clinic Schedule Database** - Stores clinic operating hours
- **D11: Audit Log Database** - Stores system activity logs

---

## 📋 Data Flow Diagram (Text Representation)

```
┌─────────┐
│ Patient │
└────┬────┘
     │
     │ Login Credentials
     │ Registration Data
     │ Appointment Request
     │ Profile Update
     │
     ▼
┌─────────────────────────────────┐
│ 1.0 User Authentication         │
│    & Registration               │
└────┬───────────────┬────────────┘
     │               │
     │               │ User Data
     │               │
     ▼               ▼
  ┌─────┐        ┌─────┐
  │ D1  │        │ D2  │
  │Users│        │Pats │
  └─────┘        └─────┘
     │               │
     │               │
     ▼               ▼
┌─────────────────────────────────┐
│ 2.0 Appointment Management      │
└────┬───────────────┬────────────┘
     │               │
     │               │ Appointment Data
     │               │
     ▼               ▼
  ┌─────┐        ┌─────┐
  │ D3  │        │ D4  │
  │Apts │        │Docs │
  └─────┘        └─────┘

┌─────────┐
│  Staff  │
└────┬────┘
     │
     │ Staff Login
     │ Appointment Management
     │ Schedule Update
     │
     ▼
┌─────────────────────────────────┐
│ 4.0 Staff Management            │◄───┐
└────┬────────────────────────────┘    │
     │                                   │
     │ User Data                         │
     │                                   │
     ▼                                   │
  ┌─────┐                               │
  │ D1  │                               │
  │Users│                               │
  └─────┘                               │
     │                                   │
     │                                   │
     ▼                                   │
┌─────────────────────────────────┐     │
│ 2.0 Appointment Management      │     │
└────┬────────────────────────────┘     │
     │                                   │
     │ Appointment Data                  │
     │                                   │
     ▼                                   │
  ┌─────┐                               │
  │ D3  │                               │
  │Apts │                               │
  └─────┘                               │
     │                                   │
     │                                   │
     ▼                                   │
┌─────────────────────────────────┐     │
│ 7.0 Schedule Management         │─────┘
└────┬────────────────────────────┘
     │
     │ Schedule Data
     │
     ▼
  ┌─────┐
  │ D6  │
  │Sched│
  └─────┘

┌─────────┐
│  Admin  │
└────┬────┘
     │
     │ Admin Login
     │ Staff Creation
     │ Doctor Management
     │ Service Management
     │ System Oversight
     │
     ▼
┌─────────────────────────────────┐
│ 4.0 Staff Management            │
└────┬────────────────────────────┘
     │
     │ Staff Data
     │
     ▼
  ┌─────┐
  │ D1  │
  │Users│
  └─────┘
     │
     ▼
┌─────────────────────────────────┐
│ 5.0 Doctor Management           │
└────┬────────────────────────────┘
     │
     │ Doctor Data
     │
     ▼
  ┌─────┐
  │ D4  │
  │Docs │
  └─────┘
     │
     ▼
┌─────────────────────────────────┐
│ 6.0 Service Management          │
└────┬────────────────────────────┘
     │
     │ Service Data
     │
     ▼
  ┌─────┐
  │ D5  │
  │Srvcs│
  └─────┘
     │
     ▼
┌─────────────────────────────────┐
│ 12.0 Reports & Analytics        │
└────┬────────────────────────────┘
     │
     │ Query Data
     │
     ▼
  ┌─────┐   ┌─────┐   ┌─────┐
  │ D3  │   │ D2  │   │ D4  │
  │Apts │   │Pats │   │Docs │
  └─────┘   └─────┘   └─────┘
     │
     ▼
┌─────────────────────────────────┐
│ 13.0 Audit Log Management       │
└────┬────────────────────────────┘
     │
     │ Log Data
     │
     ▼
  ┌─────┐
  │ D11 │
  │Audit│
  └─────┘

┌─────────┐
│ Patient │
└────┬────┘
     │
     │ Medical History Request
     │ Session Image Upload
     │
     ▼
┌─────────────────────────────────┐
│ 3.0 Patient Management          │
└────┬────────────────────────────┘
     │
     │ Patient Data
     │
     ▼
  ┌─────┐
  │ D2  │
  │Pats │
  └─────┘
     │
     ▼
┌─────────────────────────────────┐
│ 9.0 Medical History Management  │
└────┬────────────────────────────┘
     │
     │ Medical Records
     │
     ▼
  ┌─────┐
  │ D7  │
  │MedHx│
  └─────┘
     │
     ▼
┌─────────────────────────────────┐
│ 10.0 Session Images Management  │
└────┬────────────────────────────┘
     │
     │ Image Data
     │
     ▼
  ┌─────┐
  │ D8  │
  │Imgs │
  └─────┘
```

---

## 🔄 Detailed Data Flows

### Process 1.0: User Authentication & Registration

**From Patient:**
- Login Credentials → 1.0 → Authentication Token
- Registration Data → 1.0 → D2 (Patients)
- Password Recovery Request → 1.0 → Recovery Response

**From Staff/Admin:**
- Login Credentials → 1.0 → Authentication Token
- Registration Data → 1.0 → D1 (Users)

**To Data Stores:**
- 1.0 → D1: Store user account data
- 1.0 → D2: Store patient account data

---

### Process 2.0: Appointment Management

**From Patient:**
- Appointment Booking Request → 2.0 → Appointment Confirmation

**From Staff:**
- Appointment Creation Request → 2.0 → Appointment Record
- Status Change Request → 2.0 → Updated Appointment

**Data Flows:**
- 2.0 → D3: Create/Update/Read/Delete appointments
- D3 → 2.0: Retrieve appointment data
- D2 → 2.0: Retrieve patient information
- D4 → 2.0: Retrieve doctor information
- D5 → 2.0: Retrieve service information
- D6 → 2.0: Check doctor availability

---

### Process 3.0: Patient Management

**From Patient:**
- Profile Update Request → 3.0 → Updated Profile

**From Staff/Admin:**
- Patient Search Query → 3.0 → Patient List

**Data Flows:**
- 3.0 → D2: Update patient profiles
- D2 → 3.0: Retrieve patient data
- D7 → 3.0: Retrieve medical history
- D8 → 3.0: Retrieve session images

---

### Process 4.0: Staff Management

**From Admin:**
- Staff Creation Request → 4.0 → Staff Account
- Staff Update Request → 4.0 → Updated Staff Account

**Data Flows:**
- 4.0 → D1: Create/Update/Delete staff accounts
- D1 → 4.0: Retrieve staff information

---

### Process 5.0: Doctor Management

**From Admin:**
- Doctor Creation Request → 5.0 → Doctor Profile
- Doctor Update Request → 5.0 → Updated Doctor Profile

**Data Flows:**
- 5.0 → D4: Create/Update/Delete doctor records
- D4 → 5.0: Retrieve doctor information
- D6 → 5.0: Retrieve doctor schedules

---

### Process 6.0: Service Management

**From Admin:**
- Service Creation Request → 6.0 → Service Record
- Service Update Request → 6.0 → Updated Service

**Data Flows:**
- 6.0 → D5: Create/Update/Delete services
- D5 → 6.0: Retrieve service information

---

### Process 7.0: Schedule Management

**From Staff/Admin:**
- Schedule Creation Request → 7.0 → Schedule Record
- Schedule Update Request → 7.0 → Updated Schedule

**Data Flows:**
- 7.0 → D6: Create/Update/Delete schedules
- D6 → 7.0: Retrieve schedule information
- D4 → 7.0: Retrieve doctor information

---

### Process 8.0: Clinic Schedule Management

**From Staff/Admin:**
- Operating Hours Update → 8.0 → Clinic Schedule

**Data Flows:**
- 8.0 → D10: Update clinic operating hours
- D10 → 8.0: Retrieve clinic schedule

---

### Process 9.0: Medical History Management

**From Staff/Admin:**
- Medical Record Entry → 9.0 → Medical History Record

**Data Flows:**
- 9.0 → D7: Create/Update/Read medical history
- D7 → 9.0: Retrieve medical records
- D2 → 9.0: Retrieve patient information
- D4 → 9.0: Retrieve doctor information
- D5 → 9.0: Retrieve service information

---

### Process 10.0: Session Images Management

**From Staff:**
- Image Upload Request → 10.0 → Session Image Record

**Data Flows:**
- 10.0 → D8: Store session images
- D8 → 10.0: Retrieve session images
- D2 → 10.0: Retrieve patient information

---

### Process 11.0: Promotions Management

**From Admin:**
- Promotion Creation Request → 11.0 → Promotion Record

**Data Flows:**
- 11.0 → D9: Create/Update/Delete promotions
- D9 → 11.0: Retrieve active promotions

---

### Process 12.0: Reports & Analytics

**From Admin:**
- Report Query → 12.0 → Report Data

**Data Flows:**
- D3 → 12.0: Appointment statistics
- D2 → 12.0: Patient statistics
- D4 → 12.0: Doctor statistics
- D5 → 12.0: Service statistics

---

### Process 13.0: Audit Log Management

**From All Processes:**
- Activity Events → 13.0 → Audit Log Entry

**Data Flows:**
- 13.0 → D11: Store audit log entries
- D11 → 13.0: Retrieve audit logs

---

## 📊 Data Dictionary

### Data Stores

**D1: Users**
- id, username, password, role, email, full_name, created_at, updated_at

**D2: Patients**
- id, username, password, role, email, full_name, phone, date_of_birth, address, created_at, updated_at

**D3: Appointments**
- id, patient_id, doctor_id, service_id, date, time, status, notes, created_at

**D4: Doctors**
- id, name, specialty, available, created_at, updated_at

**D5: Services**
- id, name, description, duration, price, created_at, updated_at

**D6: Schedules**
- id, doctor_id, day, start_time, end_time

**D7: Medical History**
- id, patient_id, doctor_id, service_id, date, time, treatment_notes, remarks

**D8: Session Images**
- id, patient_id, doctor_id, service_id, title, date, image_data, photo_type, photo_label, description

**D9: Promotions**
- id, title, description, discount, valid_until, original_price, price

**D10: Clinic Schedule**
- id, day_of_week, is_open, open_time, close_time

**D11: Audit Log**
- id, user_id, user_role, action_type, resource_type, resource_id, details, timestamp

---

## 🔐 Security & Access Control

- **Authentication:** All processes require valid authentication tokens
- **Authorization:** Role-based access control (Admin, Staff, Patient)
- **Audit Trail:** All system activities logged to D11 (Audit Log)

---

## 📝 Notes

- All data flows are bidirectional (read/write operations)
- Processes interact with multiple data stores for comprehensive data retrieval
- External entities can only access processes they have permissions for
- System maintains referential integrity through foreign key relationships

---

**Document Version:** 1.0  
**Last Updated:** January 2025  
**System:** M.C DENTAL CLINIC Appointment Management System

