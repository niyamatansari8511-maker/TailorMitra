<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'config.php';
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in']!==true){
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - TailorMitra</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        * { transition: all 0.2s ease; }
        body { background: #0f172a; font-family: 'Inter', system-ui, sans-serif; }
        .sidebar-item:hover { background: #1e293b; transform: translateX(4px); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -12px rgba(0,0,0,0.3); }
        input, select, textarea { border-radius: 12px; border: 1px solid #334155; background: #1e293b; color: #f1f5f9; padding: 0.6rem 1rem; width: 100%; }
        input:focus, select:focus { outline: none; border-color: #3b82f6; ring: 2px solid #3b82f6; }
        .table-container { border-radius: 20px; overflow: auto; }
        .btn-primary { background: #3b82f6; }
        .btn-primary:hover { background: #2563eb; }
    </style>
</head>
<body class="antialiased">

<div class="flex h-screen">
    <!-- Sidebar - Admin Theme -->
    <div class="w-72 bg-slate-800 shadow-xl z-10 flex flex-col">
        <div class="p-6 border-b border-slate-700">
            <div class="flex items-center gap-3">
                <i class="fas fa-cut text-3xl text-blue-400"></i>
                <span class="text-2xl font-bold text-white">Tailor<span class="text-blue-400">Mitra</span></span>
            </div>
            <p class="text-xs text-slate-400 mt-2">Admin Panel</p>
        </div>
        <div class="flex-1 py-6 px-4 space-y-2">
            <div class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer bg-slate-700 text-white font-semibold" data-section="tailors">
                <i class="fas fa-users w-5"></i> <span>Tailors</span>
            </div>
            <div class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer text-slate-300 hover:bg-slate-700" data-section="rates">
                <i class="fas fa-tags w-5"></i> <span>Piece Rates</span>
            </div>
            <div class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer text-slate-300 hover:bg-slate-700" data-section="production">
                <i class="fas fa-boxes w-5"></i> <span>All Production</span>
            </div>
            <div class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer text-slate-300 hover:bg-slate-700" data-section="attendance">
                <i class="fas fa-calendar-check w-5"></i> <span>Attendance</span>
            </div>
            <div class="sidebar-item flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer text-slate-300 hover:bg-slate-700" data-section="salary">
                <i class="fas fa-calculator w-5"></i> <span>Salary</span>
            </div>
        </div>
        <div class="p-4 border-t border-slate-700">
            <div class="flex items-center gap-3 px-2 py-2">
                <i class="fas fa-user-shield text-2xl text-blue-400"></i>
                <div class="flex-1">
                    <p class="text-sm font-bold text-white">Admin</p>
                    <p class="text-xs text-slate-400">Supervisor</p>
                </div>
                <a href="logout.php" class="bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded-full text-sm flex items-center gap-1"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 overflow-y-auto p-6 md:p-8">
        <!-- Top navbar with welcome -->
        <div class="flex justify-between items-center mb-8 bg-slate-800 p-4 rounded-2xl shadow-md">
            <div>
                <h1 class="text-2xl font-bold text-white">Admin Dashboard</h1>
                <p class="text-slate-400 text-sm">Manage tailors, rates, production & salaries</p>
            </div>
            <div class="flex gap-3">
                <span class="text-slate-300"><i class="fas fa-bell"></i></span>
            </div>
        </div>

        <!-- Tailors Section -->
        <div id="tailors-section" class="section-content">
            <div class="bg-slate-800 rounded-2xl shadow-md p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-white"><i class="fas fa-users text-blue-400 mr-2"></i> Tailors List</h3>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl flex items-center gap-2" data-bs-toggle="modal" data-bs-target="#addTailorModal"><i class="fas fa-plus"></i> Add Tailor</button>
                </div>
                <div id="tailorsList" class="table-container"></div>
            </div>
        </div>

        <!-- Piece Rates Section -->
        <div id="rates-section" class="section-content hidden">
            <div class="bg-slate-800 rounded-2xl shadow-md p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-white"><i class="fas fa-tags text-blue-400 mr-2"></i> Piece Rates</h3>
                    <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl flex items-center gap-2" data-bs-toggle="modal" data-bs-target="#addOperationModal"><i class="fas fa-plus"></i> Add Operation</button>
                </div>
                <div id="ratesList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
                <button id="saveRatesBtn" class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-xl"><i class="fas fa-save mr-2"></i> Save All Rates</button>
            </div>
        </div>

        <!-- All Production Section -->
        <div id="production-section" class="section-content hidden">
            <div class="bg-slate-800 rounded-2xl shadow-md p-6">
                <h3 class="text-xl font-bold text-white mb-4"><i class="fas fa-boxes text-blue-400 mr-2"></i> Production Records</h3>
                <div class="flex gap-3 mb-4">
                    <input type="date" id="prodFilterDate" class="w-64">
                    <button id="filterProdBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl"><i class="fas fa-filter mr-2"></i> Filter</button>
                </div>
                <div id="allProdList" class="table-container"></div>
            </div>
        </div>

        <!-- Attendance Section -->
        <div id="attendance-section" class="section-content hidden">
            <div class="bg-slate-800 rounded-2xl shadow-md p-6">
                <h3 class="text-xl font-bold text-white mb-4"><i class="fas fa-calendar-check text-blue-400 mr-2"></i> Attendance Report</h3>
                <div class="flex gap-3 mb-4">
                    <input type="date" id="attDate" class="w-64">
                    <button id="viewAttBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl"><i class="fas fa-eye mr-2"></i> View</button>
                </div>
                <div id="attReport"></div>
            </div>
        </div>

        <!-- Salary Section -->
        <div id="salary-section" class="section-content hidden">
            <div class="bg-slate-800 rounded-2xl shadow-md p-6">
                <h3 class="text-xl font-bold text-white mb-4"><i class="fas fa-calculator text-blue-400 mr-2"></i> Salary Calculator</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <select id="salaryTailor" class="bg-slate-700 border-slate-600"></select>
                    <input type="month" id="salaryMonth" class="bg-slate-700 border-slate-600">
                    <button id="calcSalary" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl"><i class="fas fa-calculator mr-2"></i> Calculate</button>
                </div>
                <div id="salaryResult"></div>
            </div>
        </div>
    </div>
</div>

<!-- Add Tailor Modal -->
<div class="modal fade fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" id="addTailorModal" tabindex="-1">
    <div class="bg-slate-800 rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h5 class="text-xl font-bold text-white">Add New Tailor</h5>
            <button class="text-slate-400 hover:text-white text-2xl" data-bs-dismiss="modal">&times;</button>
        </div>
        <div class="space-y-3">
            <input type="text" id="tailorName" class="bg-slate-700 border-slate-600 text-white" placeholder="Full Name">
            <input type="text" id="tailorPhone" class="bg-slate-700 border-slate-600 text-white" placeholder="Phone Number">
            <input type="text" id="tailorPin" class="bg-slate-700 border-slate-600 text-white" maxlength="4" placeholder="4-digit PIN">
        </div>
        <div class="flex justify-end gap-3 mt-6">
            <button class="bg-slate-600 hover:bg-slate-500 text-white px-4 py-2 rounded-xl" data-bs-dismiss="modal">Cancel</button>
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl" id="saveTailorBtn">Save</button>
        </div>
    </div>
</div>

<!-- Edit Tailor Modal -->
<div class="modal fade fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" id="editTailorModal" tabindex="-1">
    <div class="bg-slate-800 rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h5 class="text-xl font-bold text-white">Edit Tailor</h5>
            <button class="text-slate-400 hover:text-white text-2xl" data-bs-dismiss="modal">&times;</button>
        </div>
        <input type="hidden" id="editTailorId">
        <div class="space-y-3">
            <input type="text" id="editTailorName" class="bg-slate-700 border-slate-600 text-white" placeholder="Full Name">
            <input type="text" id="editTailorPhone" class="bg-slate-700 border-slate-600 text-white" placeholder="Phone Number">
            <input type="text" id="editTailorPin" class="bg-slate-700 border-slate-600 text-white" maxlength="4" placeholder="New PIN (leave blank to keep current)">
        </div>
        <div class="flex justify-end gap-3 mt-6">
            <button class="bg-slate-600 hover:bg-slate-500 text-white px-4 py-2 rounded-xl" data-bs-dismiss="modal">Cancel</button>
            <button class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-xl" id="updateTailorBtn">Update Tailor</button>
        </div>
    </div>
</div>

<!-- Add Operation Modal -->
<div class="modal fade fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50" id="addOperationModal" tabindex="-1">
    <div class="bg-slate-800 rounded-2xl shadow-xl w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h5 class="text-xl font-bold text-white">Add New Operation</h5>
            <button class="text-slate-400 hover:text-white text-2xl" data-bs-dismiss="modal">&times;</button>
        </div>
        <div class="space-y-3">
            <input type="text" id="operationName" class="bg-slate-700 border-slate-600 text-white" placeholder="Operation Name (e.g., 'Ironing')">
            <input type="number" step="0.50" id="operationRate" class="bg-slate-700 border-slate-600 text-white" placeholder="Initial Rate (₹ per piece)">
        </div>
        <div class="flex justify-end gap-3 mt-6">
            <button class="bg-slate-600 hover:bg-slate-500 text-white px-4 py-2 rounded-xl" data-bs-dismiss="modal">Cancel</button>
            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl" id="addOperationBtn">Add Operation</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function loadTailors(){
    $.get('api/get_tailors.php', function(d){
        let h='<table class="min-w-full divide-y divide-slate-700"><thead class="bg-slate-700"><tr><th class="px-6 py-3 text-left text-xs text-slate-300">ID</th><th class="px-6 py-3 text-left text-xs text-slate-300">Name</th><th class="px-6 py-3 text-left text-xs text-slate-300">Phone</th><th class="px-6 py-3 text-left text-xs text-slate-300">PIN</th><th class="px-6 py-3 text-left text-xs text-slate-300">Actions</th></tr></thead><tbody class="divide-y divide-slate-700">';
        d.forEach(t=>{
            h+=`<tr class="hover:bg-slate-700/50"><td class="px-6 py-3 text-sm text-slate-200">${t.id}</td><td class="px-6 py-3 text-sm text-slate-200">${t.name}</td><td class="px-6 py-3 text-sm text-slate-200">${t.phone}</td><td class="px-6 py-3 text-sm text-slate-200">${t.pin_code}</td><td class="px-6 py-3"><button class="bg-yellow-600 hover:bg-yellow-700 text-white px-3 py-1 rounded-lg text-sm edit-tailor-btn" data-id="${t.id}" data-name="${t.name}" data-phone="${t.phone}" data-pin="${t.pin_code}"><i class="fas fa-edit"></i> Edit</button> <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm del-tailor" data-id="${t.id}"><i class="fas fa-trash"></i> Delete</button></td></tr>`;
        });
        h+='</tbody><table>';
        $('#tailorsList').html(h);
    },'json');
}
function loadRates(){
    $.get('api/get_rates.php', function(d){
        let h='';
        d.forEach(op=>{
            h+=`<div class="bg-slate-700 rounded-xl p-4 relative">
                    <div class="absolute top-2 right-2">
                        <button class="text-red-400 hover:text-red-300 delete-op" data-id="${op.id}"><i class="fas fa-trash"></i></button>
                    </div>
                    <label class="text-slate-200 block mb-2">${op.operation_name}</label>
                    <input type="number" step="0.50" class="bg-slate-600 border-slate-500 text-white rate-val" data-id="${op.id}" value="${op.current_rate}">
                </div>`;
        });
        $('#ratesList').html(h);
    },'json');
}
function loadAllProduction(date=''){
    $.get('api/get_production_all.php', {date:date}, function(d){
        let h='<table class="min-w-full divide-y divide-slate-700"><thead class="bg-slate-700"><tr><th class="px-4 py-2 text-left text-xs text-slate-300">Date</th><th class="px-4 py-2 text-left text-xs text-slate-300">Tailor</th><th class="px-4 py-2 text-left text-xs text-slate-300">Operation</th><th class="px-4 py-2 text-left text-xs text-slate-300">Qty</th><th class="px-4 py-2 text-left text-xs text-slate-300">Rate</th><th class="px-4 py-2 text-left text-xs text-slate-300">Total</th><th class="px-4 py-2 text-left text-xs text-slate-300">Company</th><th class="px-4 py-2 text-left text-xs text-slate-300">Colour</th><th class="px-4 py-2 text-left text-xs text-slate-300">Style</th><th class="px-4 py-2 text-left text-xs text-slate-300">Code</th></tr></thead><tbody class="divide-y divide-slate-700">';
        d.forEach(p=>{ let total = p.quantity * p.rate_at_time; h+=`<tr class="hover:bg-slate-700/50"><td class="px-4 py-2 text-sm text-slate-200">${p.production_date}</td><td class="px-4 py-2 text-sm text-slate-200">${p.tailor_name}</td><td class="px-4 py-2 text-sm text-slate-200">${p.operation_name}</td><td class="px-4 py-2 text-sm text-slate-200">${p.quantity}</td><td class="px-4 py-2 text-sm text-slate-200">₹${p.rate_at_time}</td><td class="px-4 py-2 text-sm text-green-400">₹${total}</td><td class="px-4 py-2 text-sm text-slate-200">${p.company_name||'-'}</td><td class="px-4 py-2 text-sm text-slate-200">${p.colour||'-'}</td><td class="px-4 py-2 text-sm text-slate-200">${p.style||'-'}</td><td class="px-4 py-2 text-sm text-slate-200">${p.product_code||'-'}</td></tr>`; });
        h+='</tbody></table>';
        $('#allProdList').html(h);
    },'json');
}
function loadAttendance(date){
    $.get('api/get_attendance_report.php', {date:date}, function(d){
        let h=`<div class="bg-slate-700 rounded-xl p-3 mb-3"><span class="text-white">Date: ${d.date}</span></div><table class="min-w-full"><thead class="bg-slate-700"><tr><th class="px-6 py-3 text-left text-xs text-slate-300">Tailor</th><th class="px-6 py-3 text-left text-xs text-slate-300">Status</th></tr></thead><tbody>`;
        d.data.forEach(a=>{ let cls = a.status=='Present'?'text-green-400':'text-red-400'; h+=`<tr><td class="px-6 py-3 text-sm text-slate-200">${a.name}</td><td class="px-6 py-3 text-sm ${cls}">${a.status||'Not marked'}</td></tr>`; });
        h+='</tbody></table>';
        $('#attReport').html(h);
    },'json');
}
function loadTailorDropdown(){
    $.get('api/get_tailor_dropdown.php', function(d){
        let opts='<option value="">Select Tailor</option>';
        d.forEach(t=>{ opts+=`<option value="${t.id}">${t.name}</option>`; });
        $('#salaryTailor').html(opts);
    },'json');
}
$(document).ready(function(){
    loadTailors(); loadRates(); loadTailorDropdown();
    $('[data-section]').click(function(){
        $('[data-section]').removeClass('bg-slate-700 text-white').addClass('text-slate-300');
        $(this).addClass('bg-slate-700 text-white').removeClass('text-slate-300');
        let sec = $(this).data('section');
        $('.section-content').addClass('hidden');
        $(`#${sec}-section`).removeClass('hidden');
        if(sec=='production') loadAllProduction();
        if(sec=='attendance') loadAttendance(new Date().toISOString().slice(0,10));
    });
    $('#saveTailorBtn').click(function(){
        let btn=$(this); btn.prop('disabled',true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
        $.post('api/add_tailor.php', {name:$('#tailorName').val(), phone:$('#tailorPhone').val(), pin:$('#tailorPin').val()}, function(res){
            if(res.success){ $('#addTailorModal').modal('hide'); loadTailors(); alert('Tailor added'); }
            else alert(res.error||'Failed');
            btn.prop('disabled',false).html('Save');
        },'json').fail(function(){ btn.prop('disabled',false).html('Save'); alert('Network error'); });
    });
    $(document).on('click','.edit-tailor-btn',function(){
        let id=$(this).data('id'), name=$(this).data('name'), phone=$(this).data('phone'), pin=$(this).data('pin');
        $('#editTailorId').val(id);
        $('#editTailorName').val(name);
        $('#editTailorPhone').val(phone);
        $('#editTailorPin').val('');
        $('#editTailorModal').modal('show');
    });
    $('#updateTailorBtn').click(function(){
        let id=$('#editTailorId').val(), name=$('#editTailorName').val(), phone=$('#editTailorPhone').val(), pin=$('#editTailorPin').val();
        if(!name||!phone){ alert('Name and Phone required'); return; }
        let btn=$(this); btn.prop('disabled',true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
        $.post('api/update_tailor.php', {id:id, name:name, phone:phone, pin:pin}, function(res){
            if(res.success){ $('#editTailorModal').modal('hide'); loadTailors(); alert('Tailor updated'); }
            else alert(res.error||'Update failed');
            btn.prop('disabled',false).html('Update Tailor');
        },'json').fail(function(){ btn.prop('disabled',false).html('Update Tailor'); alert('Network error'); });
    });
    $(document).on('click','.del-tailor',function(){
        let id=$(this).data('id');
        if(confirm('Delete tailor? This will remove all their attendance and production records.'))
            $.post('api/delete_tailor.php', {id:id}, function(){ loadTailors(); },'json');
    });
    $('#saveRatesBtn').click(function(){
        let rates=[]; $('.rate-val').each(function(){ rates.push({id:$(this).data('id'), rate:$(this).val()}); });
        $.post('api/update_rates.php', {rates:JSON.stringify(rates)}, function(){ alert('Rates updated'); },'json');
    });
    // FIXED: Delete operation using direct data-id
    $(document).on('click','.delete-op',function(){
        let id = $(this).data('id');  // directly from button's data-id attribute
        if(!id){
            alert('Operation ID not found');
            return;
        }
        if(confirm('Delete this operation? This will remove it permanently. (Production records using this operation will NOT be deleted, but they will become orphaned - better to delete operations only if no production exists.)')){
            $.post('api/delete_operation.php', {id:id}, function(res){
                if(res.success){
                    loadRates();
                    alert('Operation deleted successfully');
                } else {
                    alert('Error: ' + (res.error || 'Unknown error'));
                }
            },'json').fail(function(xhr){
                alert('Server error: ' + xhr.status + ' - ' + xhr.statusText);
            });
        }
    });
    $('#addOperationBtn').off('click').on('click', function(){
        let $btn = $(this);
        let name = $('#operationName').val().trim();
        let rate = $('#operationRate').val().trim();
        if(!name || !rate){ alert('Please enter operation name and rate'); return; }
        if(isNaN(parseFloat(rate)) || parseFloat(rate) <= 0){ alert('Valid rate required'); return; }
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Adding...');
        $.ajax({
            url: 'api/add_operation.php', type: 'POST', data: { name: name, rate: rate }, dataType: 'json', timeout: 10000,
            success: function(res){
                if(res.success){
                    alert('Operation added successfully');
                    $('#addOperationModal').modal('hide');
                    $('#operationName').val('');
                    $('#operationRate').val('');
                    loadRates();
                } else {
                    alert(res.error || 'Failed to add operation');
                }
            },
            error: function(xhr, status){ alert('Error: ' + status + '. Please try again.'); },
            complete: function(){ $btn.prop('disabled', false).html('<i class="fas fa-plus"></i> Add Operation'); }
        });
    });
    $('#filterProdBtn').click(function(){ let date=$('#prodFilterDate').val(); loadAllProduction(date); });
    $('#viewAttBtn').click(function(){ let date=$('#attDate').val(); loadAttendance(date); });
    $('#calcSalary').click(function(){
        let tailor_id=$('#salaryTailor').val(), month=$('#salaryMonth').val();
        if(!tailor_id||!month){ alert('Select tailor and month'); return; }
        $.post('api/calculate_salary.php', {tailor_id:tailor_id, month:month}, function(res){
            $('#salaryResult').html(`<div class="bg-slate-700 rounded-xl p-4 text-center"><span class="text-slate-300">Total Salary</span><div class="text-3xl font-bold text-green-400">₹${res.total_salary}</div></div>`);
        },'json');
    });
    var addTailorModal = new bootstrap.Modal(document.getElementById('addTailorModal'));
    var editTailorModal = new bootstrap.Modal(document.getElementById('editTailorModal'));
    var addOperationModal = new bootstrap.Modal(document.getElementById('addOperationModal'));
    $('[data-bs-target="#addTailorModal"]').click(function(){ addTailorModal.show(); });
    $('[data-bs-dismiss="modal"]').click(function(){ addTailorModal.hide(); editTailorModal.hide(); addOperationModal.hide(); });
});
</script>
</body>
</html>