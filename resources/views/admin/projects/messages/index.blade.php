<!-- Messages Management Main Content -->
<x-app-layout>
    <div
        style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; max-width: 1400px; margin: 0 auto; padding: 0 24px; margin-top: 20px;">

        <!-- Header Section -->
        <div
            style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px; margin-bottom: 32px;">
            <div>
                <h1
                    style="font-size: clamp(1.75rem, 5vw, 2.25rem); font-weight: 600; color: #1a1a1a; margin: 0 0 8px 0; letter-spacing: -0.02em;">
                    Messages Management</h1>
                <p style="font-size: 0.9rem; color: #6b6b6b; margin: 0; line-height: 1.5;">Manage and respond to all
                    contact form inquiries.</p>
            </div>
            <a href="#"
                style="background: #1a1a1a; color: white; padding: 12px 24px; border-radius: 40px; text-decoration: none; font-size: 0.85rem; font-weight: 500; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease;"
                onmouseover="this.style.background='#2d2d2d'; this.style.transform='translateY(-2px)';"
                onmouseout="this.style.background='#1a1a1a'; this.style.transform='translateY(0)';">✓ Mark All as
                Read</a>
        </div>

        <!-- Statistics Cards Row -->
        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">

            <!-- Total Messages Card -->
            <div style="background: white; border-radius: 24px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #efefef; transition: all 0.3s ease; cursor: default;"
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(0,0,0,0.08)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.04)';">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div
                        style="width: 48px; height: 48px; background: rgba(59,130,246,0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3b82f6"
                            stroke-width="2">
                            <path
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                </div>
                <div style="font-size: 2.2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 4px;">48</div>
                <div style="font-size: 0.85rem; color: #6b6b6b;">Total Messages</div>
                <div style="font-size: 0.7rem; color: #10b981; margin-top: 8px;">+12 this month</div>
            </div>

            <!-- Unread Messages Card -->
            <div style="background: white; border-radius: 24px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #efefef; transition: all 0.3s ease; cursor: default;"
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(0,0,0,0.08)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.04)';">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div
                        style="width: 48px; height: 48px; background: rgba(245,158,11,0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#f59e0b"
                            stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 6v6l4 2" />
                        </svg>
                    </div>
                </div>
                <div style="font-size: 2.2rem; font-weight: 700; color: #f97316; margin-bottom: 4px;">8</div>
                <div style="font-size: 0.85rem; color: #6b6b6b;">Unread Messages</div>
                <div style="font-size: 0.7rem; color: #f97316; margin-top: 8px;">Needs attention</div>
            </div>

            <!-- Important Messages Card -->
            <div style="background: white; border-radius: 24px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #efefef; transition: all 0.3s ease; cursor: default;"
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(0,0,0,0.08)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.04)';">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div
                        style="width: 48px; height: 48px; background: rgba(239,68,68,0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ef4444"
                            stroke-width="2">
                            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                        </svg>
                    </div>
                </div>
                <div style="font-size: 2.2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 4px;">5</div>
                <div style="font-size: 0.85rem; color: #6b6b6b;">Important Messages</div>
                <div style="font-size: 0.7rem; color: #ef4444; margin-top: 8px;">Flagged by system</div>
            </div>

            <!-- Archived Messages Card -->
            <div style="background: white; border-radius: 24px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #efefef; transition: all 0.3s ease; cursor: default;"
                onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 12px 24px rgba(0,0,0,0.08)';"
                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.04)';">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                    <div
                        style="width: 48px; height: 48px; background: rgba(107,114,128,0.1); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6b7280"
                            stroke-width="2">
                            <path d="M4 4v16h16V4H4z" />
                            <path d="M8 9h8M8 13h6" />
                        </svg>
                    </div>
                </div>
                <div style="font-size: 2.2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 4px;">12</div>
                <div style="font-size: 0.85rem; color: #6b6b6b;">Archived Messages</div>
                <div style="font-size: 0.7rem; color: #6b7280; margin-top: 8px;">Older conversations</div>
            </div>
        </div>

        <!-- Search + Filter Section -->
        <div
            style="background: white; border-radius: 20px; padding: 20px; margin-bottom: 32px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #efefef;">
            <div style="display: flex; flex-wrap: wrap; gap: 16px; align-items: flex-end;">
                <!-- Search Input -->
                <div style="flex: 2; min-width: 200px;">
                    <label
                        style="display: block; font-size: 0.7rem; font-weight: 600; color: #8b8b8b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Search
                        Messages</label>
                    <div style="position: relative;">
                        <svg style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px;"
                            viewBox="0 0 24 24" fill="none" stroke="#a0a0a0" stroke-width="2">
                            <circle cx="10" cy="10" r="7" />
                            <path d="M21 21l-6-6" />
                        </svg>
                        <input type="text" placeholder="Search by name or email..."
                            style="width: 100%; padding: 12px 12px 12px 42px; border: 1px solid #e0e0e0; border-radius: 14px; font-size: 0.85rem; outline: none; transition: all 0.2s; font-family: inherit;"
                            onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.1)';"
                            onblur="this.style.borderColor='#e0e0e0'; this.style.boxShadow='none';">
                    </div>
                </div>
                <!-- Filter Dropdown -->
                <div style="flex: 1; min-width: 140px;">
                    <label
                        style="display: block; font-size: 0.7rem; font-weight: 600; color: #8b8b8b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Status</label>
                    <select
                        style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 14px; font-size: 0.85rem; background: white; cursor: pointer; outline: none; font-family: inherit;"
                        onfocus="this.style.borderColor='#3b82f6';" onblur="this.style.borderColor='#e0e0e0';">
                        <option>All Messages</option>
                        <option>Unread</option>
                        <option>Read</option>
                        <option>Important</option>
                    </select>
                </div>
                <!-- Sort Dropdown -->
                <div style="flex: 1; min-width: 140px;">
                    <label
                        style="display: block; font-size: 0.7rem; font-weight: 600; color: #8b8b8b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Sort
                        By</label>
                    <select
                        style="width: 100%; padding: 12px; border: 1px solid #e0e0e0; border-radius: 14px; font-size: 0.85rem; background: white; cursor: pointer; outline: none; font-family: inherit;"
                        onfocus="this.style.borderColor='#3b82f6';" onblur="this.style.borderColor='#e0e0e0';">
                        <option>Latest First</option>
                        <option>Oldest First</option>
                        <option>Sender A-Z</option>
                    </select>
                </div>
                <!-- Unread Toggle Button -->
                <div>
                    <label
                        style="display: block; font-size: 0.7rem; font-weight: 600; color: #8b8b8b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px;">Filter</label>
                    <button
                        style="padding: 12px 20px; background: #f0f0f0; border: 1px solid #e0e0e0; border-radius: 14px; font-size: 0.85rem; cursor: pointer; transition: all 0.2s; font-family: inherit; font-weight: 500;"
                        onmouseover="this.style.background='#e8e8e8';" onmouseout="this.style.background='#f0f0f0';">🔔
                        Unread Only</button>
                </div>
            </div>
        </div>

        <!-- Messages List Section with Side Preview Layout -->
        <div style="display: flex; flex-wrap: wrap; gap: 24px; margin-bottom: 40px;">

            <!-- Messages List Column -->
            <div style="flex: 1.2; min-width: 300px;">
                <div style="display: flex; flex-direction: column; gap: 16px;">

                  @if ($messages->isNotEmpty())
    @foreach ($messages as $message)
    <div style="background: white; border-radius: 20px; padding: 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); border: 1px solid #efefef; transition: all 0.2s ease; margin-bottom: 15px;">
        <div style="display: flex; gap: 14px;">
            <div style="width: 48px; height: 48px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; flex-shrink: 0;">
                {{ substr($message->name, 0, 2) }}
            </div>
            <div style="flex: 1;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 8px; margin-bottom: 4px;">
                    <span style="font-weight: 600; color: #1a1a1a;">{{ $message->name }}</span>
                    <span style="font-size: 0.7rem; color: #a0a0a0;">{{ $message->created_at->diffForHumans() }}</span>
                </div>
                <div style="font-size: 0.75rem; color: #8b8b8b; margin-bottom: 6px;">
                    {{ $message->email }}
                </div>
                <p style="font-size: 0.85rem; color: #5e5e5e; line-height: 1.4; margin: 6px 0;">
                    {{ $message->message }}
                </p>

                {{-- Buttons Container --}}
                <div style="display: flex; gap: 12px; margin-top: 12px; align-items: center;">
                    
                    {{-- View Button --}}
                    <a href="{{ route('admin.messages.show', $message->id) }}" 
                       style="font-size: 0.7rem; color: #3b82f6; text-decoration: none; font-weight: 500;">
                       View
                    </a>

                    {{-- Delete Form --}}
                    <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" style="margin: 0; padding: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Are you sure you want to delete this message?')"
                                style="font-size: 0.7rem; color: #dc2626; border: none; background: none; cursor: pointer; padding: 0; font-weight: 500;">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@else
    <p style="color: #666; text-align: center; padding: 20px;">No messages found.</p>
@endif

                </div>
            </div>


        </div>

        <!-- Empty State Section (Hidden by default) -->
        <div style="display: none; text-align: center; padding: 60px 20px; background: white; border-radius: 32px; margin-bottom: 40px; border: 1px solid #efefef;"
            id="emptyState">
            <div style="font-size: 5rem; margin-bottom: 16px;">📭</div>
            <h3 style="font-size: 1.3rem; font-weight: 500; color: #1a1a1a; margin: 0 0 8px 0;">No Messages Found</h3>
            <p style="font-size: 0.9rem; color: #8b8b8b; margin: 0;">When visitors send messages, they'll appear here.
            </p>
        </div>

        <!-- Quick Action Buttons -->
        <div
            style="display: flex; flex-wrap: wrap; gap: 16px; justify-content: flex-start; margin-top: 20px; margin-bottom: 32px;">
            <a href="#"
                style="background: #1a1a1a; color: white; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-size: 0.85rem; font-weight: 500; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;"
                onmouseover="this.style.background='#2d2d2d'; this.style.transform='translateY(-2px)';"
                onmouseout="this.style.background='#1a1a1a'; this.style.transform='translateY(0)';">🔄 Refresh
                Messages</a>

            <a href="#"
                style="background: white; color: #1a1a1a; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-size: 0.85rem; font-weight: 500; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #e0e0e0;"
                onmouseover="this.style.background='#f5f5f5'; this.style.transform='translateY(-2px)';"
                onmouseout="this.style.background='white'; this.style.transform='translateY(0)';">📥 Export
                Messages</a>

            <a href="#"
                style="background: white; color: #1a1a1a; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-size: 0.85rem; font-weight: 500; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px; border: 1px solid #e0e0e0;"
                onmouseover="this.style.background='#f5f5f5'; this.style.transform='translateY(-2px)';"
                onmouseout="this.style.background='white'; this.style.transform='translateY(0)';">✓ Delete Selected</a>
        </div>

        <!-- Responsive Styles -->
        <style media="screen">
            @media (max-width: 768px) {
                div[style*="grid-template-columns"] {
                    grid-template-columns: 1fr !important;
                }

                div[style*="padding: 0 24px"] {
                    padding: 0 16px !important;
                }

                div[style*="display: flex; flex-wrap: wrap; gap: 12px; justify-content: flex-start"] a {
                    width: 100% !important;
                    justify-content: center;
                }

                div[style*="flex: 1.2; min-width: 300px"] {
                    flex: auto !important;
                }

                div[style*="flex: 1; min-width: 300px"] {
                    flex: auto !important;
                }

                div[style*="justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 8px; margin-bottom: 4px"] {
                    flex-direction: column;
                }

                div[style*="display: flex; gap: 12px; margin-top: 12px"] {
                    flex-wrap: wrap;
                }
            }

            @media (max-width: 480px) {
                div[style*="border-radius: 24px"] {
                    border-radius: 20px !important;
                }

                div[style*="border-radius: 20px"] {
                    border-radius: 16px !important;
                }
            }
        </style>
    </div>
</x-app-layout>
