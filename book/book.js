// Public Booking Page - Customer Side

document.addEventListener('DOMContentLoaded', () => {
    // Check if health screening was passed
    const screeningPassed = sessionStorage.getItem('healthScreeningPassed');
    if (!screeningPassed) {
        // Show health screening modal
        showHealthScreeningModal();
    }
    
    // Load services
    loadServicesDisplay();
    loadProcedureDropdown();
    
    // Set date constraint: Allow dates from today onwards (dynamic)
    const appointmentDateInput = document.getElementById('appointmentDate');
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    
    // Set minimum to tomorrow (or today if same day booking allowed)
    const minDate = tomorrow.toISOString().split('T')[0];
    appointmentDateInput.min = minDate;
    
    // Allow booking up to 2 weeks in advance
    const maxDate = new Date(today);
    maxDate.setDate(maxDate.getDate() + 14); // 2 weeks = 14 days
    appointmentDateInput.max = maxDate.toISOString().split('T')[0];
    
    // Handle form submission
    document.getElementById('bookingForm').addEventListener('submit', handleBookingSubmit);
    
    // Handle health screening form submission
    document.getElementById('healthScreeningForm').addEventListener('submit', handleHealthScreeningSubmit);
    
    // Auto-fill form if user is logged in
    const currentUser = Storage.getCurrentUser();
    if (currentUser && currentUser.role === 'patient') {
        document.getElementById('customerName').value = currentUser.fullName || '';
        document.getElementById('customerContact').value = currentUser.phone || '';
    }
});

// Show health screening modal
function showHealthScreeningModal() {
    const modal = document.getElementById('healthScreeningModal');
    modal.classList.add('show');
}

// Close health screening modal
function closeHealthScreeningModal() {
    const modal = document.getElementById('healthScreeningModal');
    modal.classList.remove('show');
}

// Go back from health screening
function goBackFromScreening() {
    CustomConfirm.show(
        'Are you sure you want to go back? You will need to complete the health screening to book an appointment.',
        'Go Back',
        {
            confirmText: 'Yes, Go Back',
            cancelText: 'No, Stay',
            onConfirm: () => {
                sessionStorage.removeItem('healthScreeningPassed');
                window.location.href = '../home/index.html';
            },
            onCancel: () => {
                // Stay on current page - do nothing
            }
        }
    );
}

// Handle health screening submission
function handleHealthScreeningSubmit(e) {
    e.preventDefault();
    
    // Get all answers
    const answers = {
        q1: document.querySelector('input[name="q1"]:checked').value,
        q2: document.querySelector('input[name="q2"]:checked').value,
        q3: document.querySelector('input[name="q3"]:checked').value,
        q4: document.querySelector('input[name="q4"]:checked').value,
        q5: document.querySelector('input[name="q5"]:checked').value
    };
    
    // Check if any answer is "yes"
    const hasSymptoms = Object.values(answers).some(answer => answer === 'yes');
    
    if (hasSymptoms) {
        // User has symptoms - show custom alert
        CustomAlert.error('Based on your responses, we recommend that you stay at home and contact your health care provider.\n\nFor your safety and the safety of others, please reschedule your appointment once you have recovered.\n\nFor urgent dental concerns, please call the clinic directly.');
        
        setTimeout(() => {
            CustomConfirm.show(
                'Would you like to go to our contact page to get in touch with us?',
                'Contact Us',
                {
                    confirmText: 'Yes, Go to Contact',
                    cancelText: 'No, Go to Home',
                    onConfirm: () => {
                        window.location.href = '../contact/contact.html';
                    },
                    onCancel: () => {
                        // Cancel goes to Home Page, not contact page
                        document.getElementById('healthScreeningForm').reset();
                        closeHealthScreeningModal();
                        window.location.href = '../home/index.html';
                    }
                }
            );
        }, 2000);
    } else {
        // All answers are "no" - proceed to booking
        sessionStorage.setItem('healthScreeningPassed', 'true');
        sessionStorage.setItem('screeningDate', new Date().toISOString());
        
        // Show success message
        CustomAlert.success('Thank you for completing the health screening.\n\nYou may now proceed with your booking.');
        
        // Close modal
        closeHealthScreeningModal();
    }
}

// Load and display services in the grid
function loadServicesDisplay() {
    const services = Storage.getServices();
    const container = document.getElementById('servicesList');
    
    // Display first 6 services
    const displayServices = services.slice(0, 6);
    
    container.innerHTML = displayServices.map(service => `
        <div class="service-card">
            <h4>${service.name}</h4>
            <p>${service.description}</p>
            <div class="price">${Utils.toPeso(service.price)}</div>
        </div>
    `).join('');
}

// Populate procedure dropdown
function loadProcedureDropdown() {
    const services = Storage.getServices();
    const select = document.getElementById('dentalProcedure');
    
    const consultationOption = '<option value="consultation">Consultation (₱500 only, free with any dental procedure)</option>';
    const serviceOptions = services.map(s => 
        `<option value="${s.id}" data-price="${s.price}">${s.name} - ${Utils.toPeso(s.price)}</option>`
    ).join('');
    
    select.innerHTML = '<option value="">Select Procedure</option>' + consultationOption + serviceOptions;
}


// Handle booking form submission
function handleBookingSubmit(e) {
    e.preventDefault();
    
    // Check if user is logged in FIRST
    const currentUser = Storage.getCurrentUser();
    
    if (!currentUser) {
        // Not logged in - show error and redirect
        CustomAlert.error('You need to be logged in to book an appointment.\n\nPlease login or create an account first.');
        setTimeout(() => {
            window.location.href = '../login/login.html';
        }, 2000);
        return;
    }
    
    // Get form data
    const formData = {
        name: document.getElementById('customerName').value,
        age: document.getElementById('customerAge').value,
        contact: document.getElementById('customerContact').value,
        procedure: document.getElementById('dentalProcedure').value,
        date: document.getElementById('appointmentDate').value,
        time: document.getElementById('preferredTime').value
    };
    
    // Validate contact number format
    if (!isValidPhoneNumber(formData.contact)) {
        CustomAlert.error('Please enter a valid Philippine mobile number (e.g., 09123456789)');
        return;
    }
    
    // Validate date is not in the past
    const selectedDate = new Date(formData.date);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (selectedDate < today) {
        CustomAlert.error('You cannot book appointments in the past.\n\nPlease select today or a future date.');
        return;
    }
    
    // Check if date/time is in the past
    const selectedDateTime = new Date(formData.date + 'T' + formData.time);
    const now = new Date();
    
    if (selectedDateTime < now) {
        CustomAlert.error('You cannot select a time in the past.\n\nPlease select a future date and time for your appointment.');
        return;
    }
    
    // Check if booking is within 2 weeks in advance
    const maxDate = new Date(today);
    maxDate.setDate(maxDate.getDate() + 14); // 2 weeks = 14 days
    
    if (selectedDate > maxDate) {
        CustomAlert.error('Appointments can only be booked up to 2 weeks in advance.\n\nPlease select a date within the next 2 weeks.');
        return;
    }
    
    // User is logged in - create appointment
    createAppointment(formData, currentUser);
}

// Create appointment
function createAppointment(formData, user) {
    // Get service details
    let serviceId, serviceName;
    
    if (formData.procedure === 'consultation') {
        // Create a consultation service if it doesn't exist
        const services = Storage.getServices();
        const consultService = services.find(s => s.name.toLowerCase().includes('consultation'));
        if (consultService) {
            serviceId = consultService.id;
            serviceName = consultService.name;
        } else {
            // Use first service as fallback
            serviceId = services[0]?.id || 'srv001';
            serviceName = 'Consultation';
        }
    } else {
        serviceId = formData.procedure;
        const service = Storage.getServiceById(serviceId);
        serviceName = service ? service.name : 'Unknown Service';
    }
    
    // Get first available doctor
    const doctors = Storage.getDoctors();
    const availableDoctor = doctors.find(d => d.available) || doctors[0];
    
    if (!availableDoctor) {
        CustomAlert.error('Sorry, no dentists are currently available at this time.\n\nPlease try selecting a different time slot or contact the clinic for assistance.');
        return;
    }
    
    // Create appointment object
    const appointmentData = {
        patientId: user.id,
        doctorId: availableDoctor.id,
        serviceId: serviceId,
        date: formData.date,
        time: formData.time,
        notes: `Age: ${formData.age}, Contact: ${formData.contact}`,
        status: 'pending',
        createdBy: user.id
    };
    
    try {
        Storage.createAppointment(appointmentData);
        
        // Clear health screening status after successful booking
        sessionStorage.removeItem('healthScreeningPassed');
        sessionStorage.removeItem('screeningDate');
        
        // Log appointment booking activity
        if (typeof logActivity === 'function') {
            logActivity('appointment', 'Appointment Booked', `Patient ${user.fullName} booked appointment for ${formatDate(formData.date)} at ${formatTime(formData.time)} with ${availableDoctor.name}`);
        }
        
        // Reset form
        document.getElementById('bookingForm').reset();
        
        // Show success alert with redirect to patient dashboard
        const overlay = document.createElement('div');
        overlay.className = 'custom-alert-overlay';
        overlay.innerHTML = `
            <div class="custom-alert-modal">
                <div class="custom-alert-icon">✅</div>
                <h2 class="custom-alert-title">Success!</h2>
                <p class="custom-alert-message">Appointment Booked Successfully!\n\nService: ${serviceName}\nDentist: ${availableDoctor.name}\nDate: ${formatDate(formData.date)}\nTime: ${formatTime(formData.time)}\n\nWe'll confirm your appointment shortly.</p>
                <button class="custom-alert-button">OK</button>
            </div>
        `;
        document.body.appendChild(overlay);
        setTimeout(() => overlay.classList.add('active'), 10);
        
        // Handle button click to redirect to patient dashboard
        overlay.querySelector('.custom-alert-button').addEventListener('click', () => {
            overlay.classList.remove('active');
            setTimeout(() => {
                overlay.remove();
                window.location.href = '../dashboard/patient.html';
            }, 300);
        });
    } catch (error) {
        console.error('Error creating appointment:', error);
        // Check if it's a double-booking error
        if (error.message && error.message.includes('already booked')) {
            CustomAlert.error(`This time slot is already booked.\n\nPlease select a different date or time for your appointment.`);
        } else if (error.message && error.message.includes('Missing required')) {
            CustomAlert.error(`Missing required information.\n\nPlease fill in all required fields and try again.`);
        } else {
            CustomAlert.error(`Failed to book appointment.\n\nError: ${error.message || 'Unknown error'}\n\nPlease try again.`);
        }
        // Do NOT save appointment if there's an error - return early
        return;
    }
}

// Validate Philippine phone number
function isValidPhoneNumber(phone) {
    // Remove spaces and dashes
    const cleaned = phone.replace(/[\s-]/g, '');
    // Check if it's a valid Philippine mobile number (09XXXXXXXXX or 639XXXXXXXXX)
    return /^(09|639)\d{9}$/.test(cleaned);
}

// Format date for display
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric' 
    });
}

// Format time for display
function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const displayHour = hour > 12 ? hour - 12 : (hour === 0 ? 12 : hour);
    return `${displayHour}:${minutes || '00'} ${ampm}`;
}

// Check for pending booking after login
window.addEventListener('load', () => {
    const pendingBooking = sessionStorage.getItem('pendingBooking');
    if (pendingBooking) {
        const formData = JSON.parse(pendingBooking);
        const currentUser = Storage.getCurrentUser();
        
        if (currentUser) {
            // Auto-fill the form with pending booking data
            document.getElementById('customerName').value = formData.name || '';
            document.getElementById('customerAge').value = formData.age || '';
            document.getElementById('customerContact').value = formData.contact || '';
            document.getElementById('dentalProcedure').value = formData.procedure || '';
            document.getElementById('appointmentDate').value = formData.date || '';
            document.getElementById('preferredTime').value = formData.time || '';
            
            // Clear pending booking
            sessionStorage.removeItem('pendingBooking');
            
            // Show message
            CustomAlert.success('Welcome back! Please review your booking details and click "Book Now" to confirm.');
        }
    }
});
