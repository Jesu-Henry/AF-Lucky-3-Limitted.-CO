/**
 * AF Lucky 3 Limited Co. - API & Storage Bridge
 * Supports both Live PHP Backend (when served via Apache/XAMPP/PHP/cPanel)
 * and Local Client Persistence (when opened directly via file://)
 */

const AFLucky3API = (function () {
  // Detect if running through a real web server with PHP
  const isHttpServer = window.location.protocol === 'http:' || window.location.protocol === 'https:';
  const API_ROOT = isHttpServer ? 'api' : null;

  // Default initial mock database for direct offline / file:// usage
  const DEFAULT_SETTINGS = {
    company_name: 'AF Lucky 3 Limited Co.',
    tagline: 'Moving Goods. Connecting Businesses. Delivering Solutions.',
    industry: 'Shipping and Logistics',
    location_city: 'Tema',
    location_country: 'Ghana',
    hub_area: 'Tema Port Corridor, Greater Accra Region',
    official_phone: '+233 (0) 24 000 0000',
    official_phone_status: 'placeholder',
    official_email: 'info@aflucky3.com',
    official_email_status: 'placeholder',
    exact_office_address: 'Port Commercial Hub, Harbour Road, Community 1, Tema, Ghana',
    business_hours: 'Monday – Friday: 8:00 AM – 5:00 PM | Saturday: 9:00 AM – 2:00 PM (GMT)',
    hero_headline: 'Moving Goods. Connecting Businesses. Delivering Solutions.',
    hero_subtext: 'Your trusted partner in Tema, Ghana for seamless port clearance, freight forwarding, shipping coordination, and reliable goods delivery across the country.',
    prelaunch_checklist: {
      official_logo: { label: 'Official Vector / High-Res Company Logo', completed: false, note: 'Clean SVG corporate logo concept in place pending official files' },
      official_phone: { label: 'Verified Company Phone Lines', completed: false, note: 'Provide active Tema office and operational dispatch lines' },
      official_email: { label: 'Official Domain Email Address', completed: false, note: 'Set up corporate domain mailboxes (e.g. info@aflucky3.com)' },
      physical_address: { label: 'Exact Registered Office Address in Tema', completed: false, note: 'Digital address code / building name in Tema' },
      company_profile: { label: 'Approved Executive Company Profile', completed: false, note: 'Final review and signoff of proposed mission, vision, and core values' }
    }
  };

  const DEFAULT_QUOTES = [
    {
      id: 'demo-qt-1001',
      reference_no: 'AFL-QT-2026-1001',
      full_name: 'Kwame Mensah',
      company_name: 'Gold Coast Traders Ltd',
      email: 'k.mensah@goldcoasttraders.com',
      phone: '+233 24 123 4567',
      service_type: 'Clearing and Forwarding',
      goods_description: '2x 40ft High Cube containers of electrical spare parts and solar inverters',
      port_or_origin: 'Tema Port (MPS Terminal 3)',
      delivery_destination: 'Spintex Industrial Area, Accra',
      estimated_weight_volume: '48 tonnes / 152 CBM',
      additional_info: 'Requires urgent customs clearance support and direct trailer delivery.',
      status: 'In Progress',
      estimated_cost: '2,850',
      currency: 'GHS',
      staff_notes: 'Documents verified against ICUMS. Awaiting final terminal release fee confirmation.',
      created_at: new Date(Date.now() - 86400000 * 2).toISOString()
    },
    {
      id: 'demo-qt-1002',
      reference_no: 'AFL-QT-2026-1002',
      full_name: 'Akosua Asantewaa',
      company_name: 'Trans-Sahara Logistics',
      email: 'asantewaa@transahara.com',
      phone: '+233 20 987 6543',
      service_type: 'Goods Delivery',
      goods_description: 'Fast-Moving Consumer Goods (FMCG) pallets',
      port_or_origin: 'Tema Bonded Warehouse #4',
      delivery_destination: 'Kumasi Central Depot, Ashanti Region',
      estimated_weight_volume: '15 tonnes',
      additional_info: 'Driver team needed with covered dry cargo truck.',
      status: 'Pending',
      estimated_cost: null,
      currency: 'GHS',
      staff_notes: 'Pending driver route assignment and vehicle allocation.',
      created_at: new Date(Date.now() - 3600000 * 5).toISOString()
    }
  ];

  const DEFAULT_ENQUIRIES = [
    {
      id: 'demo-enq-8801',
      reference_no: 'AFL-ENQ-2026-8801',
      full_name: 'Daniel Osei',
      email: 'd.osei@oseiandco.gh',
      phone: '+233 24 555 1290',
      subject: 'Port Duty Calculation for Industrial Machinery',
      message: 'Hello AF Lucky 3 team, we are planning to ship agricultural processing machinery through Tema Port next month. We would like an estimated duty assessment and clarification on customs documentation required prior to vessel berthing.',
      status: 'In Progress',
      staff_notes: 'Requested HS codes from Daniel. Sent initial checklist for GPHA and GRA customs requirements.',
      created_at: new Date(Date.now() - 86400000 * 3).toISOString()
    },
    {
      id: 'demo-enq-8802',
      reference_no: 'AFL-ENQ-2026-8802',
      full_name: 'Evelyn Addo',
      email: 'evelyn.addo@accratextiles.com',
      phone: '+233 50 123 9988',
      subject: 'Driver Delivery Schedule to Tema Industrial Area',
      message: 'We have cleared cargo that needs prompt road transport from Tema port terminal to our factory warehouse. Can your drivers handle recurring deliveries twice weekly?',
      status: 'New',
      staff_notes: '',
      created_at: new Date(Date.now() - 3600000 * 8).toISOString()
    }
  ];

  // Initialize LocalStorage if empty
  function initLocalStorage() {
    if (!localStorage.getItem('aflucky3_settings')) {
      localStorage.setItem('aflucky3_settings', JSON.stringify(DEFAULT_SETTINGS));
    }
    if (!localStorage.getItem('aflucky3_quotes')) {
      localStorage.setItem('aflucky3_quotes', JSON.stringify(DEFAULT_QUOTES));
    }
    if (!localStorage.getItem('aflucky3_enquiries')) {
      localStorage.setItem('aflucky3_enquiries', JSON.stringify(DEFAULT_ENQUIRIES));
    }
  }
  initLocalStorage();

  function generateRef(prefix) {
    const year = new Date().getFullYear();
    const hex = Math.random().toString(16).substring(2, 8).toUpperCase();
    return `AFL-${prefix}-${year}-${hex}`;
  }

  return {
    // 1. Settings
    async getSettings() {
      if (isHttpServer) {
        try {
          const res = await fetch(`${API_ROOT}/settings.php`);
          if (res.ok) return await res.json();
        } catch (e) {
          console.warn('Falling back to local settings store:', e);
        }
      }
      return JSON.parse(localStorage.getItem('aflucky3_settings') || JSON.stringify(DEFAULT_SETTINGS));
    },

    async updateSettings(newSettings, token) {
      if (isHttpServer && token) {
        try {
          const res = await fetch(`${API_ROOT}/settings.php`, {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${token}` },
            body: JSON.stringify(newSettings)
          });
          if (res.ok) return await res.json();
        } catch (e) {
          console.warn('Falling back to local storage update:', e);
        }
      }
      localStorage.setItem('aflucky3_settings', JSON.stringify(newSettings));
      return { success: true, settings: newSettings };
    },

    async toggleChecklist(key, completed, note, token) {
      const settings = await this.getSettings();
      if (settings.prelaunch_checklist && settings.prelaunch_checklist[key]) {
        settings.prelaunch_checklist[key].completed = completed;
        if (note !== undefined) settings.prelaunch_checklist[key].note = note;
      }
      return await this.updateSettings(settings, token);
    },

    // 2. Quotes
    async submitQuote(quoteData) {
      if (isHttpServer) {
        try {
          const res = await fetch(`${API_ROOT}/quotes.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(quoteData)
          });
          if (res.ok) return await res.json();
        } catch (e) {
          console.warn('Falling back to local quote creation:', e);
        }
      }

      const list = JSON.parse(localStorage.getItem('aflucky3_quotes') || '[]');
      const newQuote = {
        id: 'qt_' + Date.now(),
        reference_no: generateRef('QT'),
        full_name: quoteData.full_name,
        company_name: quoteData.company_name || '',
        email: quoteData.email,
        phone: quoteData.phone,
        service_type: quoteData.service_type,
        goods_description: quoteData.goods_description,
        port_or_origin: quoteData.port_or_origin,
        delivery_destination: quoteData.delivery_destination,
        estimated_weight_volume: quoteData.estimated_weight_volume || '',
        additional_info: quoteData.additional_info || '',
        status: 'Pending',
        estimated_cost: null,
        currency: 'GHS',
        staff_notes: '',
        created_at: new Date().toISOString()
      };
      list.unshift(newQuote);
      localStorage.setItem('aflucky3_quotes', JSON.stringify(list));
      return { success: true, quote: newQuote };
    },

    async lookupQuote(referenceNo) {
      if (isHttpServer) {
        try {
          const res = await fetch(`${API_ROOT}/quotes.php?ref=${encodeURIComponent(referenceNo.trim())}`);
          if (res.ok) return await res.json();
        } catch (e) {}
      }

      const list = JSON.parse(localStorage.getItem('aflucky3_quotes') || '[]');
      const target = referenceNo.trim().toUpperCase();
      const found = list.find(q => q.reference_no.toUpperCase() === target);
      if (!found) throw new Error('No quotation found with reference ' + referenceNo);
      return found;
    },

    async getQuotes(token, filters = {}) {
      if (isHttpServer && token) {
        try {
          const params = new URLSearchParams(filters).toString();
          const res = await fetch(`${API_ROOT}/quotes.php?${params}`, {
            headers: { 'Authorization': `Bearer ${token}` }
          });
          if (res.ok) return await res.json();
        } catch (e) {}
      }

      let list = JSON.parse(localStorage.getItem('aflucky3_quotes') || '[]');
      if (filters.status && filters.status !== 'All') {
        list = list.filter(q => q.status.toLowerCase() === filters.status.toLowerCase());
      }
      if (filters.search) {
        const s = filters.search.toLowerCase();
        list = list.filter(q =>
          q.reference_no.toLowerCase().includes(s) ||
          q.full_name.toLowerCase().includes(s) ||
          q.email.toLowerCase().includes(s) ||
          q.service_type.toLowerCase().includes(s)
        );
      }
      return list;
    },

    async updateQuote(id, updates, token) {
      if (isHttpServer && token) {
        try {
          const res = await fetch(`${API_ROOT}/quotes.php?id=${encodeURIComponent(id)}`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${token}` },
            body: JSON.stringify(updates)
          });
          if (res.ok) return await res.json();
        } catch (e) {}
      }

      const list = JSON.parse(localStorage.getItem('aflucky3_quotes') || '[]');
      const idx = list.findIndex(q => q.id === id);
      if (idx !== -1) {
        list[idx] = { ...list[idx], ...updates, updated_at: new Date().toISOString() };
        localStorage.setItem('aflucky3_quotes', JSON.stringify(list));
        return { success: true, quote: list[idx] };
      }
      throw new Error('Quote not found');
    },

    async deleteQuote(id, token) {
      if (isHttpServer && token) {
        try {
          const res = await fetch(`${API_ROOT}/quotes.php?id=${encodeURIComponent(id)}`, {
            method: 'DELETE',
            headers: { 'Authorization': `Bearer ${token}` }
          });
          if (res.ok) return await res.json();
        } catch (e) {}
      }

      let list = JSON.parse(localStorage.getItem('aflucky3_quotes') || '[]');
      list = list.filter(q => q.id !== id);
      localStorage.setItem('aflucky3_quotes', JSON.stringify(list));
      return { success: true };
    },

    // 3. Enquiries
    async submitEnquiry(enquiryData) {
      if (isHttpServer) {
        try {
          const res = await fetch(`${API_ROOT}/enquiries.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(enquiryData)
          });
          if (res.ok) return await res.json();
        } catch (e) {
          console.warn('Falling back to local enquiry creation:', e);
        }
      }

      const list = JSON.parse(localStorage.getItem('aflucky3_enquiries') || '[]');
      const newEnq = {
        id: 'enq_' + Date.now(),
        reference_no: generateRef('ENQ'),
        full_name: enquiryData.full_name,
        email: enquiryData.email,
        phone: enquiryData.phone,
        subject: enquiryData.subject,
        message: enquiryData.message,
        status: 'New',
        staff_notes: '',
        created_at: new Date().toISOString()
      };
      list.unshift(newEnq);
      localStorage.setItem('aflucky3_enquiries', JSON.stringify(list));
      return { success: true, enquiry: newEnq };
    },

    async lookupEnquiry(referenceNo) {
      if (isHttpServer) {
        try {
          const res = await fetch(`${API_ROOT}/enquiries.php?ref=${encodeURIComponent(referenceNo.trim())}`);
          if (res.ok) return await res.json();
        } catch (e) {}
      }

      const list = JSON.parse(localStorage.getItem('aflucky3_enquiries') || '[]');
      const target = referenceNo.trim().toUpperCase();
      const found = list.find(e => e.reference_no.toUpperCase() === target);
      if (!found) throw new Error('No enquiry found with reference ' + referenceNo);
      return found;
    },

    async getEnquiries(token, filters = {}) {
      if (isHttpServer && token) {
        try {
          const params = new URLSearchParams(filters).toString();
          const res = await fetch(`${API_ROOT}/enquiries.php?${params}`, {
            headers: { 'Authorization': `Bearer ${token}` }
          });
          if (res.ok) return await res.json();
        } catch (e) {}
      }

      let list = JSON.parse(localStorage.getItem('aflucky3_enquiries') || '[]');
      if (filters.status && filters.status !== 'All') {
        list = list.filter(e => e.status.toLowerCase() === filters.status.toLowerCase());
      }
      if (filters.search) {
        const s = filters.search.toLowerCase();
        list = list.filter(e =>
          e.reference_no.toLowerCase().includes(s) ||
          e.full_name.toLowerCase().includes(s) ||
          e.email.toLowerCase().includes(s) ||
          e.subject.toLowerCase().includes(s)
        );
      }
      return list;
    },

    async updateEnquiry(id, updates, token) {
      if (isHttpServer && token) {
        try {
          const res = await fetch(`${API_ROOT}/enquiries.php?id=${encodeURIComponent(id)}`, {
            method: 'PATCH',
            headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${token}` },
            body: JSON.stringify(updates)
          });
          if (res.ok) return await res.json();
        } catch (e) {}
      }

      const list = JSON.parse(localStorage.getItem('aflucky3_enquiries') || '[]');
      const idx = list.findIndex(e => e.id === id);
      if (idx !== -1) {
        list[idx] = { ...list[idx], ...updates, updated_at: new Date().toISOString() };
        localStorage.setItem('aflucky3_enquiries', JSON.stringify(list));
        return { success: true, enquiry: list[idx] };
      }
      throw new Error('Enquiry not found');
    },

    async deleteEnquiry(id, token) {
      if (isHttpServer && token) {
        try {
          const res = await fetch(`${API_ROOT}/enquiries.php?id=${encodeURIComponent(id)}`, {
            method: 'DELETE',
            headers: { 'Authorization': `Bearer ${token}` }
          });
          if (res.ok) return await res.json();
        } catch (e) {}
      }

      let list = JSON.parse(localStorage.getItem('aflucky3_enquiries') || '[]');
      list = list.filter(e => e.id !== id);
      localStorage.setItem('aflucky3_enquiries', JSON.stringify(list));
      return { success: true };
    },

    // 4. Admin Authentication
    async login(username, password) {
      if (isHttpServer) {
        try {
          const res = await fetch(`${API_ROOT}/admin.php?action=login`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, password })
          });
          if (res.ok) return await res.json();
          const errData = await res.json();
          throw new Error(errData.error || 'Authentication failed');
        } catch (e) {
          if (e.message && e.message !== 'Failed to fetch') throw e;
        }
      }

      // Offline / LocalStorage verification
      if (username.toLowerCase() === 'admin' && password === 'aflucky3#2026') {
        const user = {
          id: 'admin-super-01',
          username: 'admin',
          name: 'Logistics Operations Lead',
          role: 'Administrator',
          email: 'admin@aflucky3.com',
          token: btoa('admin-super-01:admin:' + Date.now())
        };
        return { success: true, user };
      }
      throw new Error('Invalid username or password. Default staff password is: aflucky3#2026');
    },

    async getOverview(token) {
      if (isHttpServer && token) {
        try {
          const res = await fetch(`${API_ROOT}/admin.php?action=overview`, {
            headers: { 'Authorization': `Bearer ${token}` }
          });
          if (res.ok) return await res.json();
        } catch (e) {}
      }

      const quotes = JSON.parse(localStorage.getItem('aflucky3_quotes') || '[]');
      const enquiries = JSON.parse(localStorage.getItem('aflucky3_enquiries') || '[]');
      const settings = JSON.parse(localStorage.getItem('aflucky3_settings') || JSON.stringify(DEFAULT_SETTINGS));

      const pendingQuotes = quotes.filter(q => q.status === 'Pending').length;
      const quotedQuotes = quotes.filter(q => q.status === 'Quoted' || q.status === 'Completed').length;
      const newEnquiries = enquiries.filter(e => e.status === 'New').length;

      const checklist = settings.prelaunch_checklist || {};
      const keys = Object.keys(checklist);
      const completed = keys.filter(k => checklist[k].completed).length;
      const percentage = keys.length ? Math.round((completed / keys.length) * 100) : 0;

      return {
        quotes: { total: quotes.length, pending: pendingQuotes, quoted: quotedQuotes },
        enquiries: { total: enquiries.length, newCount: newEnquiries },
        launchReadiness: { completed, total: keys.length, percentage }
      };
    }
  };
})();
