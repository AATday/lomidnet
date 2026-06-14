/**
 * نوبت‌دهی آنلاین لومیدنت - نسخه بدون رندوم
 * نوبت‌ها بر اساس برنامه ثابت هر پزشک نمایش داده می‌شوند
 */

document.addEventListener('DOMContentLoaded', function() {
    
    console.log('اسکریپت نوبت دهی بارگذاری شد');
    
    // پزشکان
    const doctors = [
        { id: 1, name: 'دکتر محمد کریمی', specialty: 'متخصص ارتودنسی' },
        { id: 2, name: 'دکتر سارا رضایی', specialty: 'متخصص لمینت' },
        { id: 3, name: 'دکتر علی حسینی', specialty: 'جراح فک و صورت' }
    ];
    
    let currentDoctorId = 1;
    let calendar = null;
    
    // ==================== ساعات کاری ثابت برای هر پزشک (غیر رندوم) ====================
    // اینجا دیگه هیچ Math.random() وجود نداره
    
    const doctorWorkingHours = {
        1: [9, 10, 11, 14, 15, 16],     // دکتر کریمی
        2: [9, 10, 14, 15, 17],          // دکتر رضایی
        3: [8, 9, 12, 13, 16, 17]        // دکتر حسینی
    };
    
    // ==================== تولید نوبت‌های ثابت (بدون رندوم) ====================
    function generateFixedEvents() {
        const events = [];
        const today = new Date();
        const doctor = doctors.find(d => d.id === currentDoctorId);
        const workingHours = doctorWorkingHours[currentDoctorId] || [9, 10, 11, 14, 15, 16];
        
        // برای 14 روز آینده نوبت بساز (تاریخ‌ها ثابت هستند)
        for (let i = 1; i <= 14; i++) {
            const date = new Date(today);
            date.setDate(today.getDate() + i);
            
            // جمعه تعطیل (روز 5 = جمعه)
            if (date.getDay() === 5) continue;
            
            const formattedDate = date.toISOString().split('T')[0];
            
            // هر ساعت کاری رو به عنوان یه نوبت جداگانه اضافه کن
            for (const hour of workingHours) {
                const start = new Date(date);
                start.setHours(hour, 0, 0);
                
                const end = new Date(date);
                end.setHours(hour + 1, 0, 0);
                
                events.push({
                    id: `${currentDoctorId}_${formattedDate}_${hour}`,
                    title: `نوبت ${doctor.name}`,
                    start: start.toISOString(),
                    end: end.toISOString(),
                    extendedProps: {
                        doctorId: currentDoctorId,
                        doctorName: doctor.name,
                        appointment_date: formattedDate,
                        appointment_time: `${hour}:00:00`
                    },
                    backgroundColor: '#edb784',
                    borderColor: '#d4a06d',
                    textColor: '#2A2A2A'
                });
            }
        }
        
        return events;
    }
    
    // ==================== بارگذاری نوبت‌ها ====================
    function loadEvents() {
        if (calendar) {
            const events = generateFixedEvents();
            calendar.removeAllEvents();
            calendar.addEventSource(events);
            console.log('نوبت‌ها بارگذاری شدند - تعداد:', events.length);
        }
    }
    
    // ==================== نمایش دکمه پزشکان ====================
    function renderDoctors() {
        const container = document.getElementById('doctorList');
        if (!container) return;
        
        container.innerHTML = doctors.map(doc => `
            <button class="doctor-chip ${currentDoctorId === doc.id ? 'active' : ''}" data-id="${doc.id}">
                <i class="fas fa-user-md"></i> ${doc.name}
            </button>
        `).join('');
        
        document.querySelectorAll('.doctor-chip').forEach(btn => {
            btn.addEventListener('click', function() {
                currentDoctorId = parseInt(this.dataset.id);
                renderDoctors();
                loadEvents(); // بارگذاری مجدد نوبت‌ها با پزشک جدید
            });
        });
    }
    
    // ==================== ذخیره در دیتابیس ====================
    async function saveToDatabase(data) {
        try {
            const response = await fetch('api/save-appointment.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            return await response.json();
        } catch(e) {
            console.error('Error:', e);
            return { success: false, message: 'خطا در ارتباط با سرور' };
        }
    }
    
    // ==================== باز کردن مودال ====================
    window.openModal = function(info) {
        const props = info.event.extendedProps;
        
        document.getElementById('selectedDoctorId').value = props.doctorId;
        document.getElementById('selectedDoctorName').value = props.doctorName;
        document.getElementById('selectedDate').value = props.appointment_date;
        document.getElementById('selectedTime').value = props.appointment_time;
        
        const modal = new bootstrap.Modal(document.getElementById('bookingModal'));
        modal.show();
    }
    
    // ==================== راه‌اندازی تقویم ====================
    function initCalendar() {
        const calendarEl = document.getElementById('calendar');
        if (!calendarEl) {
            console.error('عنصر calendar یافت نشد');
            return;
        }
        
        calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'timeGridWeek,dayGridMonth'
            },
            locale: 'fa',
            direction: 'rtl',
            firstDay: 6,
            slotMinTime: '08:00:00',
            slotMaxTime: '20:00:00',
            allDaySlot: false,
            height: 'auto',
            
            eventDidMount: function(info) {
                info.el.style.cursor = 'pointer';
                info.el.style.transition = 'all 0.3s ease';
                info.el.style.borderRadius = '12px';
                info.el.style.fontWeight = '500';
                info.el.style.fontSize = '12px';
                info.el.style.padding = '4px';
                
                info.el.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.02)';
                    this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.2)';
                });
                
                info.el.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                    this.style.boxShadow = 'none';
                });
            },
            
            eventClick: function(info) {
                openModal(info);
            },
            
            nowIndicator: true
        });
        
        calendar.render();
        console.log('تقویم رندر شد');
        loadEvents();
    }
    
    // ==================== فرم ثبت نوبت ====================
    const form = document.getElementById('appointmentForm');
    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const fullname = document.getElementById('fullname')?.value.trim();
            const phone = document.getElementById('phone')?.value.trim();
            const email = document.getElementById('email')?.value.trim();
            const serviceType = document.getElementById('serviceType')?.value;
            const notes = document.getElementById('notes')?.value;
            const doctorId = document.getElementById('selectedDoctorId')?.value;
            const appointmentDate = document.getElementById('selectedDate')?.value;
            const appointmentTime = document.getElementById('selectedTime')?.value;
            
            console.log('داده فرم:', { fullname, phone, doctorId, appointmentDate, appointmentTime });
            
            if (!fullname || !phone) {
                alert('❌ لطفاً نام و تلفن را وارد کنید');
                return;
            }
            
            if (phone.length < 11) {
                alert('❌ شماره تماس باید ۱۱ رقم باشد');
                return;
            }
            
            if (!doctorId || !appointmentDate || !appointmentTime) {
                alert('❌ لطفاً یک نوبت از تقویم انتخاب کنید');
                return;
            }
            
            const result = await saveToDatabase({
                doctor_id: parseInt(doctorId),
                patient_name: fullname,
                patient_phone: phone,
                patient_email: email || null,
                appointment_date: appointmentDate,
                appointment_time: appointmentTime,
                service_type: serviceType || null,
                notes: notes || null
            });
            
            if (result.success) {
                alert(`✅ نوبت شما ثبت شد! شماره پیگیری: ${result.id}`);
                const modal = bootstrap.Modal.getInstance(document.getElementById('bookingModal'));
                if (modal) modal.hide();
                form.reset();
            } else {
                alert(`❌ خطا: ${result.message}`);
            }
        });
    }
    
    // ==================== اجرا ====================
    renderDoctors();
    initCalendar();
    
});