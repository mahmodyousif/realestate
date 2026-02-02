function openAddProjectModal() {
    document.getElementById('addProjectModal').style.display = 'block';
}

function closeAddProjectModal() {
    document.getElementById('addProjectModal').style.display = 'none';
}


function openSellUnitModal() {
    document.getElementById('sellUnitModal').style.display = 'block';
}

function closeSellUnitModal() {
    document.getElementById('sellUnitModal').style.display = 'none';
}

function openAddCompany(){
    document.getElementById("addCompanyModal").style.display = 'block';
}
function closeAddCompanyModal(){
    document.getElementById("addCompanyModal").style.display = 'none';
}

// إغلاق أي مودل عند الضغط خارج المحتوى
window.onclick = function (event) {
    const addModal = document.getElementById('addProjectModal');
    const sellModal = document.getElementById('sellUnitModal');
    const addCompany = document.getElementById('addCompanyModal');

    if (event.target === addModal) {
        closeAddProjectModal();
    }

    if (event.target === sellModal) {
        closeSellUnitModal();
    }

    if(event.target === addCompany) {
        closeAddCompanyModal();
    }
};

// نموذج بيع الوحدة 
const sellForm = document.getElementById('sellUnitForm');
if (sellForm) {
    sellForm.addEventListener('submit', function() {
        closeSellUnitModal();
    });
}

// أزرار بيع الوحدة
document.querySelectorAll('.btn-sell').forEach(btn => {
    btn.addEventListener('click', openSellUnitModal);
});

// نموذج إضافة مشروع (توضيح فقط)
const projectForm = document.getElementById('projectForm');
if (projectForm) {
    projectForm.addEventListener('submit', function () {
        closeAddProjectModal();
    });
}

// Customers Page 
function showTab(tabName) {
    // إخفاء جميع الأقسام
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.style.display = 'none';
    });
    
    // إزالة التنشيط من جميع الأزرار
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    
    // إظهار القسم المطلوب وتنشيط الزر
    document.getElementById(tabName).style.display = 'block';
    event.target.classList.add('active');
}

function openAddClientModal() {
    document.getElementById('addClientModal').style.display = 'block';
}

function closeAddClientModal() {
    document.getElementById('addClientModal').style.display = 'none';
}

// إغلاق النافذة المنبثقة عند النقر خارجها
window.onclick = function(event) {
    const modal = document.getElementById('addClientModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}



function openAddUnitModal() {
    document.getElementById('addUnitModal').style.display = 'block';
}

function closeAddUnitModal() {
    document.getElementById('addUnitModal').style.display = 'none';
}

// إغلاق عند الضغط خارج المودل
window.addEventListener('click', function (event) {
    const modal = document.getElementById('addUnitModal');
    if (event.target === modal) {
        closeAddUnitModal();
    }
});


$(document).ready(function() {
    $('.searchable-select').select2({
        width: '100%',
        dir: 'rtl',
        placeholder: "اختر مشروع",
        dropdownParent: $('#addUnitModal')
    }).on('select2:open', function () {
        document.querySelector('.select2-search__field').placeholder = 'ابحث عن مشروع...';
    });
    
});

$(document).ready(function() {
    $('.searchable-select2').select2({
        width: '100%',
        dir: 'rtl',
        placeholder: "اختر مسوق",
        dropdownParent: $('#sellUnitModal')
    }).on('select2:open', function () {
        document.querySelector('.select2-search__field').placeholder = 'ابحث عن مسوق...';
    });
    
});
$(document).ready(function() {
    $('.searchable-select3').select2({
        width: '100%',
        dir: 'rtl',
        placeholder: "اختر مشتري",
        dropdownParent: $('#sellUnitModal')
    }).on('select2:open', function () {
        document.querySelector('.select2-search__field').placeholder = 'ابحث عن مشتري...';
    });
    
});






document.addEventListener('DOMContentLoaded', function() {
    const dropdownBtn = document.getElementById('dropdown-btn');
    const dropdownContent = document.getElementById('dropdown-content');

    // عند وضع المؤشر على الزر يظهر الدروب داون
    dropdownBtn.addEventListener('mouseenter', function() {
        dropdownContent.style.display = 'block';
    });

    // عند إزالة المؤشر من الزر أو القائمة نفسها
    dropdownBtn.addEventListener('mouseleave', function() {
        setTimeout(() => {
            if (!dropdownContent.matches(':hover') && !dropdownBtn.matches(':hover')) {
                dropdownContent.style.display = 'none';
            }
        }, 100);
    });
});


function openSellUnitModal(button) {
    const unitId = button.dataset.unitId;
    const unitName = button.dataset.unitName;
    const projectName = button.dataset.projectName;
    const price = button.dataset.price;

    document.getElementById('sale_unit_id').value = unitId;
    document.getElementById('sale_unit_name').value = unitName;
    document.getElementById('sale_project_name').value = projectName;
    document.getElementById('sale_total_price').value = price;

    document.getElementById('sellUnitModal').style.display = 'block';
}

function closeSellUnitModal() {
    document.getElementById('sellUnitModal').style.display = 'none';
}

// مودل الدفعات المالية
function toggleModal() {
    const modal = document.getElementById('paymentModal');
    modal.style.display = (modal.style.display === 'flex') ? 'none' : 'flex';
}

// إغلاق النافذة عند الضغط خارجها
window.onclick = function(event) {
    const modal = document.getElementById('paymentModal');
    if (event.target == modal) toggleModal();
}