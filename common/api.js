/**
 * Frontend API Wrapper
 * Connects frontend to PHP backend API
 * Replace localStorage Storage calls with API calls
 */

// API Configuration - Load from config file if available, otherwise use default
let API_BASE_URL;
if (typeof window !== 'undefined' && window.API_BASE_URL) {
    API_BASE_URL = window.API_BASE_URL;
} else {
    // Default configuration - will be overridden by api.config.js
    API_BASE_URL = 'http://localhost:8000/api';
}

/**
 * Main API Class
 * Handles all HTTP requests to backend
 */
class API {
    /**
     * Get authentication token from session storage
     */
    static getToken() {
        return sessionStorage.getItem('token');
    }
    
    /**
     * Set authentication token
     */
    static setToken(token) {
        sessionStorage.setItem('token', token);
    }
    
    /**
     * Remove authentication token
     */
    static removeToken() {
        sessionStorage.removeItem('token');
    }
    
    /**
     * Make HTTP request to backend
     */
    static async request(endpoint, options = {}) {
        const token = this.getToken();
        
        const config = {
            ...options,
            headers: {
                'Content-Type': 'application/json',
                ...(token && { 'Authorization': `Bearer ${token}` }),
                ...options.headers
            }
        };
        
        try {
            const response = await fetch(`${API_BASE_URL}${endpoint}`, config);
            const data = await response.json();
            
            if (!data.success) {
                throw new Error(data.error || 'API request failed');
            }
            
            return data.data || data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }
    
    // ==================== AUTHENTICATION ====================
    
    /**
     * Login user
     */
    static async login(username, password) {
        const data = await this.request('/auth.php?action=login', {
            method: 'POST',
            body: JSON.stringify({ username, password })
        });
        
        if (data.token) {
            this.setToken(data.token);
        }
        
        return data;
    }
    
    /**
     * Register new patient
     */
    static async register(userData) {
        return this.request('/auth.php?action=register', {
            method: 'POST',
            body: JSON.stringify(userData)
        });
    }
    
    /**
     * Recover password
     */
    static async recoverPassword(email) {
        return this.request('/auth.php?action=recover', {
            method: 'POST',
            body: JSON.stringify({ email })
        });
    }
    
    /**
     * Logout user
     */
    static logout() {
        this.removeToken();
        sessionStorage.removeItem('currentUser');
        window.location.href = '../login/login.html';
    }
    
    // ==================== APPOINTMENTS ====================
    
    /**
     * Get all appointments or filter by patient/doctor
     */
    static async getAppointments(filters = {}) {
        const queryParams = new URLSearchParams(filters).toString();
        const endpoint = queryParams ? `/appointments.php?${queryParams}` : '/appointments.php';
        return this.request(endpoint);
    }
    
    /**
     * Get appointments by patient ID
     */
    static async getAppointmentsByPatient(patientId) {
        return this.request(`/appointments.php?patient_id=${patientId}`);
    }
    
    /**
     * Create new appointment
     */
    static async createAppointment(appointmentData) {
        return this.request('/appointments.php', {
            method: 'POST',
            body: JSON.stringify(appointmentData)
        });
    }
    
    /**
     * Update appointment
     */
    static async updateAppointment(id, updates) {
        return this.request(`/appointments.php?id=${id}`, {
            method: 'PUT',
            body: JSON.stringify(updates)
        });
    }
    
    /**
     * Delete appointment
     */
    static async deleteAppointment(id) {
        return this.request(`/appointments.php?id=${id}`, {
            method: 'DELETE'
        });
    }
    
    // ==================== DOCTORS ====================
    
    /**
     * Get all doctors
     */
    static async getDoctors(availableOnly = false) {
        const query = availableOnly ? '?available=true' : '';
        return this.request(`/doctors.php${query}`);
    }
    
    /**
     * Get doctor by ID
     */
    static async getDoctorById(id) {
        return this.request(`/doctors.php?id=${id}`);
    }
    
    /**
     * Create new doctor
     */
    static async createDoctor(doctorData) {
        return this.request('/doctors.php', {
            method: 'POST',
            body: JSON.stringify(doctorData)
        });
    }
    
    /**
     * Update doctor
     */
    static async updateDoctor(id, updates) {
        return this.request(`/doctors.php?id=${id}`, {
            method: 'PUT',
            body: JSON.stringify(updates)
        });
    }
    
    /**
     * Delete doctor
     */
    static async deleteDoctor(id) {
        return this.request(`/doctors.php?id=${id}`, {
            method: 'DELETE'
        });
    }
    
    // ==================== SERVICES ====================
    
    /**
     * Get all services
     */
    static async getServices() {
        return this.request('/services.php');
    }
    
    /**
     * Get service by ID
     */
    static async getServiceById(id) {
        return this.request(`/services.php?id=${id}`);
    }
    
    /**
     * Create new service
     */
    static async createService(serviceData) {
        return this.request('/services.php', {
            method: 'POST',
            body: JSON.stringify(serviceData)
        });
    }
    
    /**
     * Update service
     */
    static async updateService(id, updates) {
        return this.request(`/services.php?id=${id}`, {
            method: 'PUT',
            body: JSON.stringify(updates)
        });
    }
    
    /**
     * Delete service
     */
    static async deleteService(id) {
        return this.request(`/services.php?id=${id}`, {
            method: 'DELETE'
        });
    }
    
    // ==================== PATIENTS ====================
    
    /**
     * Get all patients
     */
    static async getPatients() {
        return this.request('/patients.php');
    }
    
    /**
     * Get patient by ID
     */
    static async getPatientById(id) {
        return this.request(`/patients.php?id=${id}`);
    }
    
    /**
     * Create new patient
     */
    static async createPatient(patientData) {
        return this.request('/patients.php', {
            method: 'POST',
            body: JSON.stringify(patientData)
        });
    }
    
    /**
     * Update patient
     */
    static async updatePatient(id, updates) {
        return this.request(`/patients.php?id=${id}`, {
            method: 'PUT',
            body: JSON.stringify(updates)
        });
    }
    
    /**
     * Delete patient
     */
    static async deletePatient(id) {
        return this.request(`/patients.php?id=${id}`, {
            method: 'DELETE'
        });
    }
    
    // ==================== SCHEDULES ====================
    
    /**
     * Get all schedules or filter by doctor
     */
    static async getSchedules(doctorId = null) {
        const query = doctorId ? `?doctor_id=${doctorId}` : '';
        return this.request(`/schedules.php${query}`);
    }
    
    /**
     * Get schedules by doctor ID
     */
    static async getSchedulesByDoctor(doctorId) {
        return this.request(`/schedules.php?doctor_id=${doctorId}`);
    }
    
    /**
     * Create new schedule
     */
    static async createSchedule(scheduleData) {
        return this.request('/schedules.php', {
            method: 'POST',
            body: JSON.stringify(scheduleData)
        });
    }
    
    /**
     * Update schedule
     */
    static async updateSchedule(id, updates) {
        return this.request(`/schedules.php?id=${id}`, {
            method: 'PUT',
            body: JSON.stringify(updates)
        });
    }
    
    /**
     * Delete schedule
     */
    static async deleteSchedule(id) {
        return this.request(`/schedules.php?id=${id}`, {
            method: 'DELETE'
        });
    }
    
    // ==================== MEDICAL HISTORY ====================
    
    /**
     * Get medical history by patient
     */
    static async getMedicalHistoryByPatient(patientId) {
        return this.request(`/medical-history.php?patient_id=${patientId}`);
    }
    
    /**
     * Create medical history record
     */
    static async createMedicalHistory(recordData) {
        return this.request('/medical-history.php', {
            method: 'POST',
            body: JSON.stringify(recordData)
        });
    }
    
    /**
     * Update medical history record
     */
    static async updateMedicalHistory(id, updates) {
        return this.request(`/medical-history.php?id=${id}`, {
            method: 'PUT',
            body: JSON.stringify(updates)
        });
    }
    
    /**
     * Delete medical history record
     */
    static async deleteMedicalHistory(id) {
        return this.request(`/medical-history.php?id=${id}`, {
            method: 'DELETE'
        });
    }
    
    // ==================== SESSION IMAGES ====================
    
    /**
     * Get session images by patient
     */
    static async getSessionImagesByPatient(patientId) {
        return this.request(`/session-images.php?patient_id=${patientId}`);
    }
    
    /**
     * Upload session image
     */
    static async createSessionImage(imageData) {
        return this.request('/session-images.php', {
            method: 'POST',
            body: JSON.stringify(imageData)
        });
    }
    
    /**
     * Update session image
     */
    static async updateSessionImage(id, updates) {
        return this.request(`/session-images.php?id=${id}`, {
            method: 'PUT',
            body: JSON.stringify(updates)
        });
    }
    
    /**
     * Delete session image
     */
    static async deleteSessionImage(id) {
        return this.request(`/session-images.php?id=${id}`, {
            method: 'DELETE'
        });
    }
    
    // ==================== PROMOTIONS ====================
    
    /**
     * Get all promotions
     */
    static async getPromos(activeOnly = false) {
        const query = activeOnly ? '?active=true' : '';
        return this.request(`/promotions.php${query}`);
    }
    
    /**
     * Create promotion
     */
    static async createPromo(promoData) {
        return this.request('/promotions.php', {
            method: 'POST',
            body: JSON.stringify(promoData)
        });
    }
    
    /**
     * Update promotion
     */
    static async updatePromo(id, updates) {
        return this.request(`/promotions.php?id=${id}`, {
            method: 'PUT',
            body: JSON.stringify(updates)
        });
    }
    
    /**
     * Delete promotion
     */
    static async deletePromo(id) {
        return this.request(`/promotions.php?id=${id}`, {
            method: 'DELETE'
        });
    }
    
    // ==================== CLINIC SCHEDULE ====================
    
    /**
     * Get clinic schedule
     */
    static async getClinicSchedule(day = null) {
        const query = day ? `?day=${day}` : '';
        return this.request(`/clinic-schedule.php${query}`);
    }
    
    /**
     * Update clinic schedule
     */
    static async updateClinicSchedule(day, updates) {
        return this.request(`/clinic-schedule.php?day=${day}`, {
            method: 'PUT',
            body: JSON.stringify(updates)
        });
    }
}

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = API;
}

