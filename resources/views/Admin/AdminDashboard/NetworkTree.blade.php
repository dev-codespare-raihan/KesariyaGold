@extends('layouts.AdminDashboard')

@section('title')
    Admin - Network Tree: {{ $user->name }}
@endsection

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-4">
    <div class="d-block mb-4 mb-md-0">
        <h2 class="h4 mb-0 fw-bolder">Visual Network Tree</h2>
        <p class="text-muted small mb-0">Deep dive into downline volumes and ranks.</p>
    </div>
    
    <div class="btn-group shadow-sm">
        <a href="{{ route('Admin.AdminSingleUserOverview',$user->id) }}" class="btn btn-sm btn-outline-dark fw-bold me-2 rounded">
            <i class="fas fa-arrow-left me-1"></i> Back to Root Profile
        </a>
        <button id="zoom-in" class="btn btn-sm btn-dark"><i class="fas fa-search-plus"></i></button>
        <button id="zoom-out" class="btn btn-sm btn-dark"><i class="fas fa-search-minus"></i></button>
        <button id="zoom-reset" class="btn btn-sm btn-outline-dark fw-bold">Reset View</button>
    </div>
</div>

<div class="card border-0 shadow overflow-hidden mb-4 bg-gray-50" style="height: 75vh; cursor: grab;" id="tree-wrapper">
    <div class="card-body p-0 d-flex justify-content-center align-items-start" style="min-width: 100%; min-height: 100%;">
        <div class="tree" id="tree-container">
            <div class="text-center mt-5" id="tree-loader">
                <div class="spinner-border text-info" style="width: 3rem; height: 3rem;" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <h5 class="text-muted mt-3 fw-bold">Mapping Downline Organization...</h5>
            </div>
        </div>
    </div>
</div>

<style>
    .tree ul { padding-top: 20px; position: relative; transition: all 0.5s; display: flex; justify-content: center; padding-left: 0; }
    .tree li { float: left; text-align: center; list-style-type: none; position: relative; padding: 20px 10px 0 10px; transition: all 0.5s; }
    .tree li::before, .tree li::after { content: ''; position: absolute; top: 0; right: 50%; border-top: 2px solid #d1d5db; width: 50%; height: 20px; }
    .tree li::after { right: auto; left: 50%; border-left: 2px solid #d1d5db; }
    .tree li:only-child::after, .tree li:only-child::before { display: none; }
    .tree li:only-child { padding-top: 0; }
    .tree li:first-child::before, .tree li:last-child::after { border: 0 none; }
    .tree li:last-child::before { border-right: 2px solid #d1d5db; border-radius: 0 5px 0 0; }
    .tree li:first-child::after { border-radius: 5px 0 0 0; }
    .tree ul ul::before { content: ''; position: absolute; top: 0; left: 50%; border-left: 2px solid #d1d5db; width: 0; height: 20px; transform: translateX(-50%); }

    /* WIDER, HIGH-DENSITY NODE CARD */
    .node-card { width: 280px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 0.5rem; padding: 1rem; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); display: inline-block; position: relative; transition: all 0.3s ease; text-align: left; }
    .node-card:hover { transform: translateY(-5px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); border-color: #1f2937; }

    /* Action Button positioning */
    .profile-action-btn { position: absolute; top: 12px; right: 12px; z-index: 10; }

    /* Ribbon adjustments to avoid covering the button */
    .booking-ribbon { position: absolute; top: -1px; left: -1px; width: 90px; height: 90px; overflow: hidden; border-radius: 0.5rem 0 0 0; z-index: 5; }
    .booking-ribbon::after { content: "Booking Only"; position: absolute; width: 140px; padding: 4px 0; background-color: #f59e0b; color: #fff; font-size: 0.55rem; font-weight: 800; text-transform: uppercase; text-align: center; left: -36px; top: 22px; transform: rotate(-45deg); box-shadow: 0 2px 4px rgba(0,0,0,0.2); }

    /* Expand Button */
    .node-toggle { position: absolute; bottom: -14px; left: 50%; transform: translateX(-50%); width: 28px; height: 28px; border-radius: 50%; background: #1f2937; color: white; display: flex; align-items: center; justify-content: center; cursor: pointer; font-weight: bold; font-size: 16px; line-height: 1; border: 2px solid white; z-index: 10; box-shadow: 0 2px 4px rgba(0,0,0,0.1); transition: background 0.2s; }
    .node-toggle:hover { background: #10b981; }
    .children-hidden { display: none !important; }
</style>

<script src="https://cdn.jsdelivr.net/npm/@panzoom/panzoom/dist/panzoom.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const treeContainer = document.getElementById('tree-container');
    const wrapper = document.getElementById('tree-wrapper');
    const loader = document.getElementById('tree-loader');

    // Environment-Safe Routes
    const userProfileBaseRoute = "{{ url('/admin') }}/:id/AdminSingleUserOverview";
    const treeChildrenBaseRoute = "{{ url('/admin/users') }}/:id/tree-children";
    
    // 1. Initialize Panzoom
    const panzoom = Panzoom(treeContainer, {
        maxScale: 2,
        minScale: 0.3,
        step: 0.1,
        cursor: 'grab'
    });

    wrapper.addEventListener('wheel', panzoom.zoomWithWheel);
    document.getElementById('zoom-in').addEventListener('click', panzoom.zoomIn);
    document.getElementById('zoom-out').addEventListener('click', panzoom.zoomOut);
    document.getElementById('zoom-reset').addEventListener('click', panzoom.reset);

    // 2. Fetch Root Data
    fetch("{{ route('Admin.TreeData', $user->id) }}")
        .then(res => res.json())
        .then(data => {
            loader.style.display = 'none';
            treeContainer.innerHTML = `<ul>${renderNode(data)}</ul>`;
            attachToggleEvents();
        })
        .catch(err => {
            loader.innerHTML = '<p class="text-danger fw-bold"><i class="fas fa-exclamation-triangle"></i> Failed to load network data.</p>';
            console.error('Root Fetch Error:', err);
        });

    // 3. Render High-Density Node HTML with Dynamic Colors
    function renderNode(node) {
        const formatter = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 });
        const invest = formatter.format(node.invest_amount);
        const teamBV = formatter.format(node.team_bv);
        const income = formatter.format(node.income);
        
        // Define Dynamic Colors & Badges based on EXACT status
        let avatarColor = '6b7280'; // Default Volt Gray
        let statusBadge = '';

        switch(node.status) {
            case 'active':
                avatarColor = '10b981'; // Volt Success Green
                statusBadge = '<span class="badge bg-success shadow-sm"><i class="fas fa-check-circle me-1"></i> Active</span>';
                break;
            case 'booking':
                avatarColor = 'f59e0b'; // Volt Warning Orange
                statusBadge = '<span class="badge bg-warning shadow-sm"><i class="fas fa-clock me-1"></i> Booking</span>';
                break;
            case 'blocked':
                avatarColor = 'ef4444'; // Volt Danger Red
                statusBadge = '<span class="badge bg-danger shadow-sm"><i class="fas fa-ban me-1"></i> Blocked</span>';
                break;
            case 'inactive':
            default:
                avatarColor = '6b7280'; // Volt Gray
                statusBadge = '<span class="badge bg-gray-400 shadow-sm"><i class="fas fa-times-circle me-1"></i> Inactive</span>';
                break;
        }

        // Apply the dynamic color to the avatar URL
        const avatar = `https://ui-avatars.com/api/?name=${encodeURIComponent(node.name)}&background=${avatarColor}&color=fff&bold=true`;
        
        const profileLink = userProfileBaseRoute.replace(':id', node.id);

        let html = `
            <li data-id="${node.id}">
                <div class="node-card">
                    
                    <a href="${profileLink}" target="_blank" class="btn btn-sm btn-info text-dark fw-bold profile-action-btn shadow-sm" title="View Full Profile">
                        <i class="fas fa-external-link-alt"></i> Profile
                    </a>

                    <div class="d-flex align-items-center mb-3">
                        <img src="${avatar}" class="rounded-circle border border-gray-200 shadow-sm me-3" style="width: 45px; height: 45px; object-fit: cover;">
                        <div>
                            <h6 class="fw-bolder mb-0 text-dark text-truncate" style="max-width: 130px;">${node.name}</h6>
                            <div class="small fw-bold text-primary">#${node.code}</div>
                        </div>
                    </div>
                    
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="bg-gray-50 rounded p-2 border border-gray-100 h-100">
                                <div class="text-gray-500 fw-bold mb-1" style="font-size: 0.6rem;">SELF INVESTED</div>
                                <div class="fw-bolder fs-6 text-dark">${invest}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-gray-50 rounded p-2 border border-gray-100 h-100">
                                <div class="text-gray-500 fw-bold mb-1" style="font-size: 0.6rem;">TEAM BV</div>
                                <div class="fw-bolder fs-6 text-info">${teamBV}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-gray-50 rounded p-2 border border-gray-100 h-100">
                                <div class="text-gray-500 fw-bold mb-1" style="font-size: 0.6rem;">TOTAL INCOME</div>
                                <div class="fw-bolder fs-6 text-success">${income}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-gray-50 rounded p-2 border border-gray-100 h-100 text-center">
                                <div class="text-gray-500 fw-bold mb-1" style="font-size: 0.6rem;">DIRECTS</div>
                                <div class="fw-bolder fs-6 text-dark">${node.directs} <i class="fas fa-users text-gray-400 ms-1"></i></div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top border-gray-200 pt-2 mt-2">
                        <div>${statusBadge}</div>
                        <div class="text-end">
                            <span class="text-dark small">${node.rank || 'Unranked'}</span>
                            <div class="small text-muted" style="font-size: 0.65rem;">Joined: ${node.join_date}</div>
                        </div>
                    </div>
                    
                    ${node.has_children ? `<div class="node-toggle shadow-sm" data-id="${node.id}" data-loaded="false">+</div>` : ''}
                </div>
        `;

        html += `<ul class="children-container children-hidden" id="children-${node.id}"></ul></li>`;
        return html;
    }

    // 4. Lazy Load Engine
    function attachToggleEvents() {
        document.querySelectorAll('.node-toggle').forEach(btn => {
            btn.replaceWith(btn.cloneNode(true));
        });

        document.querySelectorAll('.node-toggle').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation(); 
                
                const userId = this.getAttribute('data-id');
                const isLoaded = this.getAttribute('data-loaded') === 'true';
                const childrenContainer = document.getElementById(`children-${userId}`);

                if (isLoaded) {
                    childrenContainer.classList.toggle('children-hidden');
                    this.innerHTML = childrenContainer.classList.contains('children-hidden') ? '+' : '-';
                    return;
                }

                this.innerHTML = '<i class="fas fa-circle-notch fa-spin small"></i>';
                this.style.background = '#0ea5e9'; 
                
                const fetchUrl = treeChildrenBaseRoute.replace(':id', userId);
                
                fetch(fetchUrl)
                    .then(res => res.json())
                    .then(data => {
                        let childrenHtml = '';
                        data.forEach(child => {
                            childrenHtml += renderNode(child);
                        });
                        
                        childrenContainer.innerHTML = childrenHtml;
                        childrenContainer.classList.remove('children-hidden');
                        
                        this.setAttribute('data-loaded', 'true');
                        this.innerHTML = '-';
                        this.style.background = '#1f2937';
                        
                        attachToggleEvents();
                    })
                    .catch(err => {
                        console.error('Failed to load downline:', err);
                        this.innerHTML = '+';
                        this.style.background = '#e3342f';
                    });
            });
        });
    }
});
</script>   
@endsection