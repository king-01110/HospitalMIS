<script>
    const translations = {
        "en": {
            "welcome": "Welcome",
            "dashboard": "Dashboard",
            "departments": "Departments",
            "add_department": "Add Department",
            "list_departments": "List Departments",
            "doctors": "Doctors",
            "add_doctor": "Add Doctor",
            "list_doctors": "List Doctors",
            "patients": "Patients",
            "add_patient": "Add Patient",
            "list_patients": "List Patients",
            "appointments": "Appointments",
            "add_appointment": "Add Appointment",
            "list_appointments": "List Appointments",
            "medicines": "Medicines",
            "add_medicine": "Add Medicine",
            "list_medicines": "List Medicines",
            "invoices": "Invoices",
            "add_invoice": "Add Invoice",
            "list_invoices": "List Invoices",
            "reports": "Reports",
            "add_report": "Add Report",
            "list_reports": "List Reports",
            "staff": "Staff",
            "add_staff": "Add Staff",
            "list_staff": "List Staff",
            "search": "Search",
            "language": "Language",
            "english": "English",
            "pashto": "Pashto"
        },
        "ps": {

            "welcome": "خوش آمدید",
            "dashboard": "داشبورډ",
            "departments": "وزارتونه",
            "add_department": "وزارت اضافه کړئ",
            "list_departments": "وزارتونه لیست کړئ",
            "doctors": "ډاکټران",
            "add_doctor": "ډاکټر اضافه کړئ",
            "list_doctors": "ډاکټرونه لیست کړئ",
            "patients": "مریضان",
            "add_patient": "مریض اضافه کړئ",
            "list_patients": "مریضانونه لیست کړئ",
            "appointments": "ملاقاتونه",
            "add_appointment": "ملاقات اضافه کړئ",
            "list_appointments": "ملاقاتونونه لیست کړئ",
            "medicines": "دواړۍ",
            "add_medicine": "دوا اضافه کړئ",
            "list_medicines": "دواړۍ لیست کړئ",
            "invoices": "اعلانات",
            "add_invoice": "اعلانه اضافه کړئ",
            "list_invoices": "اعلاناتونه لیست کړئ",
            "reports": "راپورونه",
            "add_report": "راپور اضافه کړئ",
            "list_reports": "راپورونه لیست کړئ",
            "staff": "کارکونکي",
            "add_staff": "کارکونکي اضافه کړئ",
            "list_staff": "کارکونکي لیست کړئ",
            "search": "لټون",
            "language": "ژبه",
            "english": "انګرېزي",
            "pashto": "پښتو"

        }
    };


    function applyTranslations(lang) {
        const elements = document.querySelectorAll("[data-i18n]");
        elements.forEach(element => {
            const key = element.getAttribute("data-i18n");
            element.textContent = translations[lang][key];
        });
    }

    // Function to change language
    function changeLanguage(lang) {
        document.documentElement.setAttribute("data-lang", lang);
        localStorage.setItem("lang", lang);
        applyTranslations(lang);
    }

    // Event listener when DOM is loaded
    document.addEventListener("DOMContentLoaded", () => {
        const savedTheme = localStorage.getItem("theme") || "dark";
        const savedLang = localStorage.getItem("lang") || "en";
        document.documentElement.setAttribute("data-bs-theme", savedTheme);
        document.documentElement.setAttribute("data-lang", savedLang);
        applyTranslations(savedLang);
    });


    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('collapsed');
        document.getElementById('content').classList.toggle('collapsed');
    }

    @if(session('success'))
    toastr.success("{{ session('success') }}");
    @endif

    @if(session('error'))
    toastr.error("{{ session('error') }}");
    @endif

    @if(session('info'))
    toastr.info("{{ session('info') }}");
    @endif

    @if(session('warning'))
    toastr.warning("{{ session('warning') }}");
    @endif
</script>
