# AF Lucky 3 Limited Co. - Corporate Website & Operations Management System

A modern, full-stack corporate web application designed and built for **AF Lucky 3 Limited Co.**, a shipping, customs clearing, freight forwarding, and goods delivery company strategically based in **Tema, Ghana**.

---

## 1. Project Overview & Company Profile

- **Company Name:** AF Lucky 3 Limited Co.
- **Industry:** Shipping & Logistics
- **Headquarters / Maritime Hub:** Tema, Ghana
- **Core Operations:**
  - **Shipping Services:** Coordinating the movement of goods through international shipping lines and port terminals.
  - **Clearing and Forwarding:** Port customs clearance, documentation management, and regulatory compliance at Tema Port.
  - **Freight Forwarding:** Supporting the transportation and movement of cargo across regional and local corridors.
  - **Goods Delivery:** Arranging the safe road transportation and delivery of cargo to customers through dedicated, experienced drivers.
  - **Computer-Based Systems:** Utilizing computerized systems to manage documentation, maintain cargo records, and accurately calculate statutory customs duties and port expenses.

> **Corporate Integrity Policy:** In accordance with corporate governance requirements, this website does not invent founding years, unverified certifications, awards, or fictitious partners. Proposed Mission, Vision, and Core Values are explicitly designated for executive company signoff.

---

## 2. Technology Stack & Architecture

- **Frontend:** React 18, Vite, Tailwind CSS, Lucide Icons, React Router 6.
- **Backend:** Node.js, Express.js REST API.
- **Database & Persistence:** Modular file-backed JSON/ACID database store (in `server/data/`) with zero external database dependencies required for instant startup, easily migratable to MySQL or PostgreSQL.
- **Design System:** Corporate Navy Blue (`#0A192F`, `#0F2A4A`) as primary, crisp white/slate background, and rich gold/amber (`#D97706`, `#F59E0B`) as the accent color.

---

## 3. Modular Architecture (Independent Linked Models)

As requested, each business model is organized into its own dedicated file and linked together via the aggregator:

```
AF Lucky 3 Limited Co./
├── server/
│   ├── models/
│   │   ├── db.js             # Base persistence engine with atomic write transactions
│   │   ├── Quote.js          # Quotation model (validation, reference ID generation, stats)
│   │   ├── Enquiry.js        # Customer enquiry & contact message model
│   │   ├── Setting.js        # Company profile, contacts, hours, & pre-launch checklist
│   │   ├── AdminUser.js      # Authorized staff authentication & token management
│   │   └── index.js          # Central aggregator linking all models together
│   ├── routes/
│   │   ├── quotes.js         # Public quote submission & admin quotation controls
│   │   ├── enquiries.js      # Public enquiry submission & admin enquiry controls
│   │   ├── settings.js       # Company info retrieval & admin settings updates
│   │   └── admin.js          # Staff login, session verification & dashboard metrics
│   ├── middleware/
│   │   └── auth.js           # Administrative session authorization
│   ├── data/                 # JSON persistent database collections
│   └── server.js             # Express API server entry point & static frontend host
├── src/
│   ├── components/
│   │   ├── Logo.jsx          # Corporate text-based logo concept with shipping/arrow symbol
│   │   ├── Navbar.jsx        # Responsive navigation with quote trigger & status lookup
│   │   ├── Footer.jsx        # Corporate footer with Tema, Ghana hub details & hours
│   │   ├── PrelaunchBanner.jsx # Top preview notice & launch readiness drawer
│   │   ├── QuoteModal.jsx    # Instant interactive quotation modal
│   │   └── StatusLookupModal.jsx # Real reference number lookup against operations database
│   ├── pages/
│   │   ├── Home.jsx          # Corporate landing page with hero, services, & workflow
│   │   ├── About.jsx         # Profile, Who We Are, What We Do, Proposed Mission/Vision/Values
│   │   ├── Services.jsx      # In-depth breakdown of all 5 logistics services
│   │   ├── Process.jsx       # 5-stage visual process diagram & operational FAQ
│   │   ├── Quote.jsx         # Dedicated full-page quotation request form
│   │   ├── Contact.jsx       # Contact form with validation & interactive Tema map
│   │   ├── AdminLogin.jsx    # Staff authentication portal
│   │   └── AdminDashboard.jsx# Comprehensive staff management console
│   ├── context/
│   │   └── CompanyContext.jsx# Global settings state, modals & notification alerts
│   ├── services/
│   │   └── api.js            # Frontend API client
│   ├── App.jsx               # Routing & application shell
│   ├── main.jsx              # DOM entry point
│   └── index.css             # Tailwind base & custom components
├── dist/                     # Optimized production bundle
├── package.json              # Unified dependencies & scripts
├── vite.config.js            # Vite build configuration with API reverse proxy
└── tailwind.config.js        # Custom theme colors (Navy, Gold, fonts)
```

---

## 4. Key Website Pages & Features

### A. Home Page (`/`)
- **Hero Section:** Large high-impact logistics backdrop with the headline:
  > *"Moving Goods. Connecting Businesses. Delivering Solutions."*
- Prominent **Get a Quote** and **Explore Our Services** action buttons.
- Quick Rate & Assistance calculator teaser.
- Core service highlight cards with direct quote triggers.
- Feature on **Computer-Based Logistics Systems** (duty calculations, documentation, port expenses).
- 5-stage operational workflow summary.

### B. About Us Page (`/about`)
- **Who We Are** and **What We Do** reflecting actual business activities.
- Operational hub in **Tema, Ghana** near Tema Harbour and container terminals.
- **Proposed Mission, Vision, and Core Values:** Integrity, Precision, Reliability, and Customer-Centered Communication (clearly presented for company approval).
- Technology-assisted duty calculation and driver network overview.

### C. Services Page (`/services`)
Comprehensive sections for all 5 core logistics services:
1. **Shipping Services:** Shipping line coordination, vessel schedules, Bill of Lading processing, and terminal liaison.
2. **Clearing and Forwarding:** Port customs declarations, computerized duty assessments, physical examination coordination, and release processing.
3. **Freight Forwarding:** Multimodal cargo transit planning and regional freight movement.
4. **Goods Delivery:** Dedicated network of vetted commercial drivers transporting cargo safely from port gates to customer premises.
5. **Logistics Services:** Consignment recording, inventory transit coordination, and landing cost calculations.

### D. Our Process Page (`/process`)
Interactive 5-stage visual process diagram:
1. **Stage 01:** Goods arrive through port or shipping line at Tema Harbour.
2. **Stage 02:** Office documentation and computerized duty & port expenses calculation.
3. **Stage 03:** Clearing and forwarding activities coordinated with customs and port authorities.
4. **Stage 04:** Drivers transport the goods securely on the road.
5. **Stage 05:** Goods delivered to customer with sign-off and Proof of Delivery (POD).
- Operational FAQ answering clearance requirements, duty estimation, and driver delivery timelines.

### E. Contact Us Page (`/contact`)
- Contact form with client-side validation and live backend submission.
- Official location: **Tema, Ghana**.
- Space for configurable official telephone and corporate email.
- Interactive OpenStreetMap view centered on the **Tema Port Maritime Logistics Corridor**.

### F. Request a Quote (`/quote` and Global Modal)
- Fields: Full Name, Company Name (optional), Email, Phone Number, Service Required, Description of Goods, Port/Collection Location, Delivery Destination, Estimated Weight/Volume, Additional Instructions.
- On submission, generates a verified unique reference number (e.g. `AFL-QT-2026-XXXX`).

### G. Real Request Status Lookup (`StatusLookupModal`)
- *No fake live GPS tracking:* Customers can enter their official reference code (`AFL-QT-XXXX` or `AFL-ENQ-XXXX`) to query the real database status of their request recorded by the Tema operations desk.

### H. Staff Admin Dashboard (`/admin`)
- **Credentials:**
  - **Username:** `admin`
  - **Password:** `aflucky3#2026`
- **Features:**
  - **Overview Metrics:** Total quotes, pending reviews, quoted requests, new enquiries, and launch readiness percentage.
  - **Quotations Manager:** Search and filter quotes by status (Pending, In Progress, Quoted, Completed, Cancelled). Inspect cargo details, assign estimated costs in GHS or USD, and save internal staff notes.
  - **Customer Enquiries:** View messages, update statuses, record staff follow-up notes, and archive tickets.
  - **Company Settings:** Update official telephone numbers, email address, physical Tema address, business hours, and hero text directly. Changes update the live website immediately.
  - **Launch Checklist Manager:** Track verification of corporate logo, telephone lines, domain email, and registered office address.

---

## 5. How to Run Locally

### Prerequisites
- Node.js (v18 or higher; tested on Node v24)
- npm (v9 or higher)

### Installation
```bash
# Clone or navigate to the project directory
cd "c:\Users\JESU HACKMAN\Desktop\Codes\AF Lucky 3 LimtTed. CO"

# Install all dependencies (if not already installed)
npm install
```

### Running the Development Environment
You can run both frontend and backend concurrently or independently:

**Option 1: Run Backend API Server**
```bash
npm run server
# Server starts on http://localhost:5000
```

**Option 2: Run Frontend Vite Dev Server**
```bash
npm run dev
# Frontend starts on http://localhost:3000 (proxies /api to http://localhost:5000)
```

**Option 3: Run Full Production Server**
```bash
# Build frontend bundle
npm run build

# Start combined production server (serves API and built frontend)
npm start
# Visit http://localhost:5000 in your browser
```

---

## 6. Pre-Launch Checklist (Company Information Needed Before Launch)

Before public launch, the following items should be supplied by AF Lucky 3 Limited Co. management and entered into the Admin Dashboard:

| Item | Status | Action Required |
|------|--------|-----------------|
| **Official Company Logo** | Proposed SVG Concept Active | Supply high-resolution vector logo (.svg or .png) if an official brand mark exists. |
| **Official Telephone Lines** | Configurable placeholder | Provide active Tema office landline and operational dispatch mobile numbers. |
| **Official Business Email** | Configurable placeholder | Set up corporate domain mailboxes (e.g. `info@aflucky3.com`, `operations@aflucky3.com`). |
| **Exact Office Address** | Configurable placeholder | Supply registered building name, street address, or GhanaPost digital address in Tema. |
| **Approved Profile Signoff** | Proposed copy ready | Executive review and formal approval of proposed Mission, Vision, and Core Values. |

---

## 7. Deployment Instructions

### Deploying to Render / Railway / Heroku
1. Push this repository to GitHub or GitLab.
2. Create a new **Web Service** on Render or Railway.
3. Configure the build and start commands:
   - **Build Command:** `npm install && npm run build`
   - **Start Command:** `npm start`
4. Set environment variable (optional):
   - `PORT=5000`
5. The application will build the Vite frontend and serve both the API and client from a single unified service.

### Deploying to a Virtual Private Server (Ubuntu / Debian / Windows Server)
1. Install Node.js on the server.
2. Clone repository and run `npm install && npm run build`.
3. Use `pm2` to manage the process:
   ```bash
   npm install -g pm2
   pm2 start server/server.js --name "aflucky3-website"
   pm2 save
   pm2 startup
   ```
4. Point Nginx or Caddy reverse proxy to port `5000` with SSL (Let's Encrypt).
