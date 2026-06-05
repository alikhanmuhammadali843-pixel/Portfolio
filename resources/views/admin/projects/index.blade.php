<!-- Projects Management Main Content -->
<x-app-layout>
<div style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; max-width: 1400px; margin: 0 auto; padding: 0 24px; margin-top: 24px; margin-bottom: 40px;">

    <!-- Header Section -->
    <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px; margin-bottom: 32px;">
        <div>
            <h1 style="font-size: clamp(1.75rem, 5vw, 2.25rem); font-weight: 600; color: #1a1a1a; margin: 0 0 8px 0; letter-spacing: -0.02em;">Projects Management</h1>
            <p style="font-size: 0.9rem; color: #6b6b6b; margin: 0; line-height: 1.5;">Manage and organize all your portfolio projects in one place.</p>
        </div>
        <a href="{{ route('admin.projects.create') }}" style="background: #1a1a1a; color: white; padding: 12px 24px; border-radius: 40px; text-decoration: none; font-size: 0.85rem; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease; border: none; cursor: pointer;" onmouseover="this.style.background='#2d2d2d'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='#1a1a1a'; this.style.transform='translateY(0)';">➕ Add New Project</a>
    </div>

    <!-- Statistics Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
        
        <!-- Total Projects Card -->
        <div style="background: white; border-radius: 24px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #efefef; transition: all 0.3s ease; cursor: default;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.04)';">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div style="width: 48px; height: 48px; background: rgba(59,130,246,0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2"><path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                </div>
            </div>
            <div style="font-size: 2.2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 4px;">{{ $projects->count() }}</div>
            <div style="font-size: 0.85rem; color: #6b6b6b;">Total Projects</div>
            <div style="font-size: 0.7rem; color: #10b981; margin-top: 8px;">+{{ $projects->where('created_at', '>=', now()->subMonth())->count() }} this month</div>
        </div>

        <!-- Active Projects Card -->
        <div style="background: white; border-radius: 24px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #efefef; transition: all 0.3s ease; cursor: default;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.04)';">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div style="width: 48px; height: 48px; background: rgba(16,185,129,0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
                </div>
            </div>
            <div style="font-size: 2.2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 4px;">{{ $projects->where('status', 'Published')->count() }}</div>
            <div style="font-size: 0.85rem; color: #6b6b6b;">Active Projects</div>
            <div style="font-size: 0.7rem; color: #6b6b6b; margin-top: 8px;">{{ $projects->where('status', 'Published')->count() > 0 ? round(($projects->where('status', 'Published')->count() / $projects->count()) * 100) : 0 }}% completion rate</div>
        </div>

        <!-- Featured Projects Card -->
        <div style="background: white; border-radius: 24px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #efefef; transition: all 0.3s ease; cursor: default;" onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(0,0,0,0.08)';" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.04)';">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <div style="width: 48px; height: 48px; background: rgba(245,158,11,0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                </div>
            </div>
            <div style="font-size: 2.2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 4px;">{{ $projects->where('status', 'Featured')->count() }}</div>
            <div style="font-size: 0.85rem; color: #6b6b6b;">Featured Projects</div>
            <div style="font-size: 0.7rem; color: #f59e0b; margin-top: 8px;">★ Featured on homepage</div>
        </div>
    </div>

    <!-- Search + Filter Section -->
    <div style="background: white; border-radius: 20px; padding: 20px; margin-bottom: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #efefef;">
        <div style="display: flex; flex-wrap: wrap; gap: 16px; align-items: flex-end;">
            <!-- Search Input -->
            <div style="flex: 2; min-width: 200px;">
                <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #8b8b8b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Search Projects</label>
                <div style="position: relative;">
                    <svg style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px;" viewBox="0 0 24 24" fill="none" stroke="#a0a0a0" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="M21 21l-6-6"/></svg>
                    <input type="text" placeholder="Search by title or tech stack..." style="width: 100%; padding: 12px 12px 12px 42px; border: 1px solid #e0e0e0; border-radius: 14px; font-size: 0.85rem; outline: none; transition: all 0.2s; font-family: inherit;" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.1)';" onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none';">
                </div>
            </div>
            <!-- Filter Dropdown -->
            <div style="flex: 1; min-width: 150px;">
                <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #8b8b8b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Status</label>
                <select id="statusFilter" style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 14px; font-size: 0.85rem; background: white; cursor: pointer; outline: none; font-family: inherit;" onfocus="this.style.borderColor='#3b82f6';" onblur="this.style.borderColor='#e0e0e0';">
                    <option value="all">All Projects</option>
                    <option value="Published">Published</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Draft">Draft</option>
                </select>
            </div>
            <!-- Sort Dropdown -->
            <div style="flex: 1; min-width: 150px;">
                <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #8b8b8b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Sort By</label>
                <select id="sortFilter" style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 14px; font-size: 0.85rem; background: white; cursor: pointer; outline: none; font-family: inherit;" onfocus="this.style.borderColor='#3b82f6';" onblur="this.style.borderColor='#e0e0e0';">
                    <option value="latest">Latest First</option>
                    <option value="oldest">Oldest First</option>
                    <option value="az">A-Z</option>
                    <option value="za">Z-A</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Projects Table -->
    <div style="background: white; border-radius: 24px; overflow-x: auto; margin-bottom: 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #efefef;">
        <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
            <thead>
                <tr style="background: #f9fafb; border-bottom: 1px solid #efefef;">
                    <th style="text-align: left; padding: 16px 20px; font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Image</th>
                    <th style="text-align: left; padding: 16px 20px; font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Title</th>
                    <th style="text-align: left; padding: 16px 20px; font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Tech Stack</th>
                    <th style="text-align: left; padding: 16px 20px; font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Status</th>
                    <th style="text-align: left; padding: 16px 20px; font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Created</th>
                    <th style="text-align: center; padding: 16px 20px; font-size: 0.75rem; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Actions</th>
                </tr>
            </thead>
            <tbody id="projectsTableBody">
                @if ($projects->isNotEmpty())
                    @foreach ($projects as $project)
                        <tr class="project-row" data-status="{{ $project->status }}" data-title="{{ $project->title }}" data-created="{{ $project->created_at }}" style="border-bottom: 1px solid #efefef; transition: all 0.2s;" onmouseover="this.style.background='#fafafa';" onmouseout="this.style.background='transparent';">
                            <td style="padding: 16px 20px;">
                                @if($project->image)
                                    <div style="width: 50px; height: 50px; background: #f3f4f6; border-radius: 10px; overflow: hidden;">
                                        <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                @else
                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5"><path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                                    </div>
                                @endif
                            </td>
                            <td style="padding: 16px 20px;">
                                <div style="font-weight: 500; color: #1a1a1a; margin-bottom: 4px;">{{ $project->title }}</div>
                                <div style="font-size: 0.7rem; color: #9ca3af;">ID: #{{ $project->id }}</div>
                            </td>
                            <td style="padding: 16px 20px;">
                                <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                    @php
                                        $techs = $project->tech_stack ? explode(',', $project->tech_stack) : [];
                                    @endphp
                                    @foreach(array_slice($techs, 0, 2) as $tech)
                                        <span style="background: #f3f4f6; padding: 4px 8px; border-radius: 20px; font-size: 0.65rem; color: #4b5563;">{{ trim($tech) }}</span>
                                    @endforeach
                                    @if(count($techs) > 2)
                                        <span style="background: #f3f4f6; padding: 4px 8px; border-radius: 20px; font-size: 0.65rem; color: #4b5563;">+{{ count($techs) - 2 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td style="padding: 16px 20px;">
                                @if($project->status == 'Published')
                                    <span style="background: #e8f9ef; color: #10b981; padding: 4px 12px; border-radius: 30px; font-size: 0.7rem; font-weight: 500;">Published</span>
                                @elseif($project->status == 'In Progress')
                                    <span style="background: #fef3e8; color: #f97316; padding: 4px 12px; border-radius: 30px; font-size: 0.7rem; font-weight: 500;">In Progress</span>
                                @else
                                    <span style="background: #f3f4f6; color: #6b7280; padding: 4px 12px; border-radius: 30px; font-size: 0.7rem; font-weight: 500;">Draft</span>
                                @endif
                            </td>
                            <td style="padding: 16px 20px; font-size: 0.8rem; color: #6b6b6b;">{{ $project->created_at->format('M d, Y') }}</td>
                            <td style="padding: 16px 20px;">
                                <div style="display: flex; gap: 8px; justify-content: center;">
                                    {{-- <a href="{{ route('admin.projects.show', $project->id) }}" style="padding: 6px 12px; background: #f3f4f6; border-radius: 8px; text-decoration: none; font-size: 0.7rem; color: #374151; transition: all 0.2s;" onmouseover="this.style.background='#e5e7eb';">👁️ View</a> --}}
                                    <a href="{{ route('admin.projects.edit', $project->id) }}" style="padding: 6px 12px; background: #1a1a1a; border-radius: 8px; text-decoration: none; font-size: 0.7rem; color: white; transition: all 0.2s;" onmouseover="this.style.background='#2d2d2d';">✏️ Edit</a>
                                    <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this project?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="padding: 6px 12px; background: #fee2e2; border-radius: 8px; border: none; font-size: 0.7rem; color: #dc2626; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.background='#fecaca';">🗑️ Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" style="padding: 60px 20px; text-align: center; color: #9ca3af;">
                            <div style="font-size: 3rem; margin-bottom: 12px;">📁</div>
                            <p style="font-size: 0.9rem;">No projects found. Create your first project.</p>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- Empty State Section (Hidden by default, show when no projects exist) -->
    <div style="display: none; text-align: center; padding: 60px 20px; background: white; border-radius: 32px; margin-bottom: 40px; border: 1px solid #efefef;" id="emptyState">
        <div style="font-size: 5rem; margin-bottom: 16px;">📁</div>
        <h3 style="font-size: 1.3rem; font-weight: 500; color: #1a1a1a; margin: 0 0 8px 0;">No Projects Yet</h3>
        <p style="font-size: 0.9rem; color: #8b8b8b; margin: 0 0 24px 0;">Get started by creating your first portfolio project.</p>
        <a href="{{ route('admin.projects.create') }}" style="display: inline-block; background: #1a1a1a; color: white; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-size: 0.85rem; font-weight: 500;">➕ Add New Project</a>
    </div>

    <!-- Quick Actions Area -->
    <div style="display: flex; flex-wrap: wrap; gap: 16px; justify-content: flex-start; margin-top: 20px; margin-bottom: 32px;">
        <a href="{{ route('admin.projects.create') }}" style="background: #1a1a1a; color: white; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-size: 0.85rem; font-weight: 500; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;" onmouseover="this.style.background='#2d2d2d'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='#1a1a1a'; this.style.transform='translateY(0)';">➕ Create Project</a>
        
        <a href="#" style="background: white; color: #1a1a1a; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-size: 0.85rem; font-weight: 500; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #e0e0e0;" onmouseover="this.style.background='#f5f5f5'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='white'; this.style.transform='translateY(0)';">🖼️ Upload Project Image</a>
        
        <a href="#" style="background: white; color: #1a1a1a; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-size: 0.85rem; font-weight: 500; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #e0e0e0;" onmouseover="this.style.background='#f5f5f5'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='white'; this.style.transform='translateY(0)';">📤 Export Projects</a>
    </div>

    <!-- JavaScript for Filtering & Sorting -->
    <script>
        // Filter and Sort functionality
        function filterAndSortTable() {
            const statusFilter = document.getElementById('statusFilter').value;
            const sortFilter = document.getElementById('sortFilter').value;
            const rows = Array.from(document.querySelectorAll('#projectsTableBody .project-row'));
            
            let filteredRows = rows.filter(row => {
                if (statusFilter === 'all') return true;
                return row.getAttribute('data-status') === statusFilter;
            });
            
            // Sorting
            filteredRows.sort((a, b) => {
                const titleA = a.getAttribute('data-title').toLowerCase();
                const titleB = b.getAttribute('data-title').toLowerCase();
                const dateA = new Date(a.getAttribute('data-created'));
                const dateB = new Date(b.getAttribute('data-created'));
                
                switch(sortFilter) {
                    case 'latest':
                        return dateB - dateA;
                    case 'oldest':
                        return dateA - dateB;
                    case 'az':
                        return titleA.localeCompare(titleB);
                    case 'za':
                        return titleB.localeCompare(titleA);
                    default:
                        return 0;
                }
            });
            
            const tbody = document.getElementById('projectsTableBody');
            filteredRows.forEach(row => tbody.appendChild(row));
            
            // Show empty state if no rows
            if (filteredRows.length === 0 && rows.length > 0) {
                if (!document.getElementById('emptyRow')) {
                    const emptyRow = document.createElement('tr');
                    emptyRow.id = 'emptyRow';
                    emptyRow.innerHTML = '<td colspan="6" style="padding: 60px 20px; text-align: center; color: #9ca3af;"><div style="font-size: 3rem; margin-bottom: 12px;">🔍</div><p style="font-size: 0.9rem;">No projects match your filter.</p></td>';
                    tbody.appendChild(emptyRow);
                }
            } else {
                const emptyRow = document.getElementById('emptyRow');
                if (emptyRow) emptyRow.remove();
            }
        }
        
        document.getElementById('statusFilter').addEventListener('change', filterAndSortTable);
        document.getElementById('sortFilter').addEventListener('change', filterAndSortTable);
        
        // Search functionality
        const searchInput = document.querySelector('input[placeholder="Search by title or tech stack..."]');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('#projectsTableBody .project-row');
                let visibleCount = 0;
                
                rows.forEach(row => {
                    const title = row.querySelector('td:nth-child(2) div:first-child')?.innerText.toLowerCase() || '';
                    const techStack = row.querySelector('td:nth-child(3)')?.innerText.toLowerCase() || '';
                    
                    if (title.includes(searchTerm) || techStack.includes(searchTerm)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Show/hide empty search message
                let emptySearchRow = document.getElementById('emptySearchRow');
                if (visibleCount === 0 && rows.length > 0) {
                    if (!emptySearchRow) {
                        emptySearchRow = document.createElement('tr');
                        emptySearchRow.id = 'emptySearchRow';
                        emptySearchRow.innerHTML = '<td colspan="6" style="padding: 60px 20px; text-align: center; color: #9ca3af;"><div style="font-size: 3rem; margin-bottom: 12px;">🔍</div><p style="font-size: 0.9rem;">No projects match your search.</p></td>';
                        document.getElementById('projectsTableBody').appendChild(emptySearchRow);
                    }
                } else if (emptySearchRow) {
                    emptySearchRow.remove();
                }
            });
        }
    </script>

    <!-- Responsive Styles -->
    <style media="screen">
        @media (max-width: 768px) {
            div[style*="grid-template-columns"] {
                grid-template-columns: 1fr !important;
            }
            div[style*="padding: 0 24px"] {
                padding: 0 16px !important;
            }
            div[style*="display: flex; flex-wrap: wrap; gap: 16px; justify-content: flex-start"] a {
                width: 100% !important;
                justify-content: center;
            }
        }
        @media (max-width: 480px) {
            div[style*="border-radius: 24px"] {
                border-radius: 20px !important;
            }
            .stats-cards {
                gap: 12px !important;
            }
        }
    </style>
</div>

</x-app-layout>