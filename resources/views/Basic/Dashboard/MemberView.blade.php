@extends('layouts.Dashboard')
@section('title')
    Kesariya - Member View
@endsection
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4 mb-0">Network Tree</h2>
    
    <div class="btn-group shadow-sm">
        <button id="zoom-in" class="btn btn-sm btn-dark">
            <svg class="icon icon-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path></svg>
        </button>
        <button id="zoom-out" class="btn btn-sm btn-dark">
            <svg class="icon icon-xs" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"></path></svg>
        </button>
        <button id="zoom-reset" class="btn btn-sm btn-outline-dark">Reset</button>
    </div>
</div>

<div class="card border-0 shadow overflow-hidden mb-4" style="height: 75vh; cursor: grab;" id="tree-wrapper">
    <div class="card-body p-0 d-flex justify-content-center align-items-start" style="min-width: 100%; min-height: 100%;">
        <div class="tree" id="tree-container">
            <div class="text-center mt-5" id="tree-loader">
                <div class="spinner-border text-info" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mt-2">Loading Network...</p>
            </div>
        </div>
    </div>
</div>

<style>
    /* Modern CSS Tree Structure */
    .tree ul {
        padding-top: 20px; position: relative;
        transition: all 0.5s;
        display: flex; justify-content: center;
        padding-left: 0;
    }
    .tree li {
        float: left; text-align: center;
        list-style-type: none;
        position: relative;
        padding: 20px 10px 0 10px;
        transition: all 0.5s;
    }

    /* Connecting lines */
    .tree li::before, .tree li::after {
        content: ''; position: absolute; top: 0; right: 50%;
        border-top: 2px solid #d1d5db; /* Volt gray-300 */
        width: 50%; height: 20px;
    }
    .tree li::after { right: auto; left: 50%; border-left: 2px solid #d1d5db; }
    .tree li:only-child::after, .tree li:only-child::before { display: none; }
    .tree li:only-child { padding-top: 0; }
    .tree li:first-child::before, .tree li:last-child::after { border: 0 none; }
    .tree li:last-child::before { border-right: 2px solid #d1d5db; border-radius: 0 5px 0 0; }
    .tree li:first-child::after { border-radius: 5px 0 0 0; }

    /* Downward lines from parents */
    .tree ul ul::before {
        content: ''; position: absolute; top: 0; left: 50%;
        border-left: 2px solid #d1d5db; width: 0; height: 20px;
        transform: translateX(-50%);
    }

    /* Volt-styled Node Card */
    .node-card {
        width: 220px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        display: inline-block;
        position: relative;
        transition: all 0.3s ease;
    }
    .node-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        border-color: #1f2937;
    }

    /* NEW: The CSS Ribbon for Booking Only */
    .booking-ribbon {
        position: absolute;
        top: -1px;
        right: -1px;
        width: 90px;
        height: 90px;
        overflow: hidden;
        border-radius: 0 0.5rem 0 0;
        z-index: 5;
    }

    .booking-ribbon::after {
        content: "Booking Only";
        position: absolute;
        display: block;
        width: 140px;
        padding: 4px 0;
        background-color: #ff0000; /* Warning Orange */
        color: #fff;
        font-size: 0.6rem;
        font-weight: 800;
        text-transform: uppercase;
        text-align: center;
        right: -32px;
        top: 22px;
        transform: rotate(45deg);
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    /* Expand/Collapse Button */
    .node-toggle {
        position: absolute;
        bottom: -12px;
        left: 50%;
        transform: translateX(-50%);
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #1f2937;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-weight: bold;
        font-size: 14px;
        line-height: 1;
        border: 2px solid white;
        z-index: 10;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        transition: background 0.2s;
    }
    .node-toggle:hover { background: #10b981; }
    
    /* Hidden children state */
    .children-hidden { display: none !important; }
</style>

<script src="https://cdn.jsdelivr.net/npm/@panzoom/panzoom/dist/panzoom.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const treeContainer = document.getElementById('tree-container');
    const wrapper = document.getElementById('tree-wrapper');
    const loader = document.getElementById('tree-loader');

    // 1. Initialize Panzoom
    const panzoom = Panzoom(treeContainer, {
        maxScale: 2,
        minScale: 0.3,
        step: 0.1,
        cursor: 'grab'
    });

    // Panzoom Controls
    wrapper.addEventListener('wheel', panzoom.zoomWithWheel);
    document.getElementById('zoom-in').addEventListener('click', panzoom.zoomIn);
    document.getElementById('zoom-out').addEventListener('click', panzoom.zoomOut);
    document.getElementById('zoom-reset').addEventListener('click', panzoom.reset);

    // 2. Fetch Initial Tree Data (Root User)
    fetch('/MemberViewData') // Change to your actual route
        .then(res => res.json())
        .then(data => {
            loader.style.display = 'none';
            treeContainer.innerHTML = `<ul>${renderNode(data)}</ul>`;
            attachToggleEvents();
        })
        .catch(err => {
            loader.innerHTML = '<p class="text-danger">Failed to load network.</p>';
            console.error(err);
        });

    // 3. Render a Single Node (Uses Volt Bootstrap Classes)
    function renderNode(node) {
        // Fallback image if user has no profile pic
        const avatar = node.avatar || 'https://ui-avatars.com/api/?name=' + encodeURIComponent(node.name) + '&background=random';
        
        // Format money
        const invest = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'INR' }).format(node.invest_amount || 0);
        const income = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'INR' }).format(node.income || 0);
        
        // Status Badge
        const statusBadge = node.status === 'active' 
            ? '<span class="badge bg-success">Active</span>' 
            : '<span class="badge bg-danger">Inactive</span>';

        // NEW: Conditionally add the ribbon HTML
        const ribbonHtml = node.is_only_booked ? '<div class="booking-ribbon"></div>' : '';

        let html = `
            <li data-id="${node.id}">
                <div class="node-card">
                    ${ribbonHtml}<img src="${avatar}" class="avatar rounded-circle border border-gray-200 mb-2" style="width: 50px; height: 50px; object-fit: cover;" alt="${node.name}">
                    <h5 class="fs-6 fw-bold mb-1">${node.name}</h5>
                    <h5 class="fs-6 fw-bold mb-1">${node.code}</h5>
                    <div class="mb-2">${statusBadge} <span class="badge bg-gray-200 text-gray-800">Lvl ${node.level || 0}</span></div>
                    
                    <div class="d-flex justify-content-between border-top border-gray-100 pt-2 mt-2 text-start">
                        <div>
                            <small class="text-gray-500 d-block" style="font-size: 0.7rem;">INVESTMENT</small>
                            <span class="fw-bold fs-6 text-info">${invest}</span>
                        </div>
                        <div class="text-end">
                            <small class="text-gray-500 d-block" style="font-size: 0.7rem;">INCOME</small>
                            <span class="fw-bold fs-6 text-success">${income}</span>
                        </div>
                    </div>
                    
                    ${node.has_children ? `<div class="node-toggle" data-id="${node.id}" data-loaded="${node.children ? 'true' : 'false'}">+</div>` : ''}
                </div>
        `;

        // Render children if they were sent in the payload
        if (node.children && node.children.length > 0) {
            html += `<ul class="children-container" id="children-${node.id}">`;
            node.children.forEach(child => {
                html += renderNode(child);
            });
            html += `</ul>`;
        } else {
            // Empty container for lazy loading
            html += `<ul class="children-container children-hidden" id="children-${node.id}"></ul>`;
        }

        html += `</li>`;
        return html;
    }

    // 4. Handle Expand/Collapse & Lazy Loading
    function attachToggleEvents() {
        document.querySelectorAll('.node-toggle').forEach(btn => {
            // Remove existing listener to prevent duplicates
            btn.replaceWith(btn.cloneNode(true));
        });

        document.querySelectorAll('.node-toggle').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation(); // Prevent panning when clicking button
                
                const userId = this.getAttribute('data-id');
                const isLoaded = this.getAttribute('data-loaded') === 'true';
                const childrenContainer = document.getElementById(`children-${userId}`);

                // If already loaded, just toggle visibility (Collapse/Expand)
                if (isLoaded) {
                    childrenContainer.classList.toggle('children-hidden');
                    this.innerHTML = childrenContainer.classList.contains('children-hidden') ? '+' : '-';
                    return;
                }

                // If NOT loaded, fetch from server (Lazy Load)
                this.innerHTML = '...'; // Loading indicator
                this.style.background = '#0ea5e9'; // Volt info color
                
                fetch(`/MemberViewChildren/${userId}`)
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
                        
                        // Re-attach events for the newly added children
                        attachToggleEvents();
                    })
                    .catch(err => {
                        console.error('Failed to load children', err);
                        this.innerHTML = '+';
                    });
            });
        });
    }
});
</script>   
@endsection