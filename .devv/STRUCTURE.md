# This file is only for editing file nodes, do not break the structure

## Project Description
Professional ship brokerage platform that transforms freight rate recording into maritime intelligence. Brokers can record rates for dry bulk, tankers, containers, and general cargo vessels while visualizing shipping routes on interactive maps with distance, transit time, and waterbody analysis. Now includes advanced market analytics, admin management capabilities, automatic route calculation with precise waterbody detection, professional quote request system with USD/Metric Ton pricing, and comprehensive global port database.

## Key Features
- Complete authentication system with email OTP verification
- Comprehensive freight rate recording with enhanced cargo details (type, quantity, stowage factor)
- Ship owner and charterer management (replaced counterparty system)
- Interactive route visualization with animated ship movements and exact route mapping
- Maritime intelligence with distance calculations and automatic waterbody detection
- Professional UI designed specifically for ship brokers with deep ocean theme
- Advanced market analytics dashboard with trend analysis and condition indicators
- Admin panel for managing ports, vessel classes, and water bodies
- Real-time market trend visualization and segment analysis
- Professional quote request system with confidence scoring and USD/Metric Ton pricing
- Market condition indicators (High/Low/Stable) with real-time analysis
- Comprehensive global port database covering Africa, Middle East, India, Asia, and major global ports

## Data Storage
Tables: freight_rates (exv7ln8whwqo) - stores all freight rate records with enhanced cargo and route data
Local: Auth state persistence with Zustand, admin settings, market data cache

## Devv SDK Integration
Built-in: Authentication system, Table database for rate storage, Web reader for market data scraping
External: None required - all features use built-in services

## Special Requirements
Maritime-focused design with professional ship broker terminology and deep ocean blue color scheme. Comprehensive port database covering UAE, Middle East, India, South Asia, Africa, Southeast Asia, East Asia, and major global ports. Admin access for maritime data management. Market intelligence with real-time quote generation system displaying both time charter rates and USD/Metric Ton pricing for commodity traders.

## Port Coverage
- **UAE & Middle East**: All major ports including Jebel Ali, Fujairah, Sohar, Salalah, Jeddah, Dammam, Kuwait, Doha, and more
- **Africa**: Comprehensive coverage of East Coast (Durban, Mombasa, Dar es Salaam, Berbera), West Coast (Lagos, Tema, Abidjan, Casablanca), and Red Sea ports
- **India**: Major West Coast (Mundra, JNPT, Mumbai, Kochi) and East Coast ports (Kolkata, Chennai, Visakhapatnam, Paradip)
- **Pakistan & Bangladesh**: Karachi, Port Qasim, Gwadar, Chittagong, and emerging ports
- **Southeast Asia**: Singapore, Port Klang, Jakarta, Surabaya, Manila, Ho Chi Minh City, Bangkok, and regional hubs
- **East Asia**: China's major ports (Shanghai, Ningbo, Shenzhen), Japan (Tokyo, Osaka, Yokohama), South Korea (Busan, Incheon), Taiwan
- **Oceania**: Australia and New Zealand major ports
- **Europe & Americas**: Key global trade hubs for reference

/src
├── components/         # UI Components
│   ├── ui/            # Pre-installed shadcn/ui components  
│   ├── AdminPanel.tsx # Complete admin management for ports, vessels, water bodies
│   ├── AuthDialog.tsx # Authentication modal with OTP flow
│   ├── FreightRateForm.tsx # Enhanced rate recording with cargo details and auto-route calculation
│   ├── MarketAnalytics.tsx # Advanced market analytics and trend visualization
│   ├── QuoteRequest.tsx # Professional quote request system with USD/MT pricing and market intelligence
│   ├── RatesList.tsx  # Interactive rates history with enhanced details
│   ├── RouteVisualization.tsx # Enhanced map-like route display with exact paths
│   └── WorldMapVisualization.tsx # Advanced world map with shipping route visualization
│
├── data/              # Maritime Data
│   └── maritime-data.ts # Comprehensive global port database, vessel classes, water bodies, route calculation
│
├── hooks/             # Custom Hooks
│   ├── use-mobile.ts  # Mobile detection Hook
│   └── use-toast.ts   # Toast notification system Hook
│
├── lib/               # Utility library
│   └── utils.ts       # Utility functions, including cn function
│
├── pages/             # Page components
│   ├── HomePage.tsx   # Main platform with landing, dashboard, analytics, quotes, admin
│   └── NotFoundPage.tsx # 404 error page
│
├── services/          # Business Services
│   └── market-data-service.ts # Market data service with quote generation, USD/MT calculation, and web scraping
│
├── store/             # State management (Zustand)
│   ├── auth-store.ts  # Authentication state with email OTP system
│   └── freight-store.ts # Enhanced freight rates management with database integration
│
├── types/             # TypeScript definitions
│   └── freight.ts     # Maritime-specific types (ports, vessels, rates, cargo, database schema)
│
├── utils/             # Maritime calculations
│   └── maritime-calculations.ts # Distance, transit time, route analysis, waterbody detection
│
├── App.tsx            # Root component with React Router
├── main.tsx           # Entry file
└── index.css          # Maritime-themed design system with deep ocean blues