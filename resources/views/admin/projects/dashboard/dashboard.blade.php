<x-app-layout>
    <!-- Dashboard Main Content -->
    <div style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; max-width: 1440px; margin: 0 auto; padding: 0 24px;">

        <!-- Welcome Section -->
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-top: 24px; margin-bottom: 32px;">
            <div>
                <h1 style="font-size: clamp(24px, 5vw, 28px); font-weight: 600; color: #111827; margin: 0 0 6px 0;">Welcome back, Admin</h1>
                <p style="font-size: 14px; color: #6B7280; margin: 0;">Track your portfolio performance and manage content from one place.</p>
            </div>
            <div style="background: #F9FAFB; border-radius: 14px; padding: 10px 18px; border: 1px solid #E5E7EB;">
                <p style="margin: 0; font-size: 13px; font-weight: 500; color: #374151;" id="currentDate"></p>
            </div>
        </div>

        <!-- Stats Grid - 3 Cards -->
        <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 32px;">
            
            <!-- Card 1 - Total Projects -->
            <div style="background: white; border-radius: 18px; padding: 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
                    <div style="width: 40px; height: 40px; background: #EFF6FF; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="1.5"><path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                    </div>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: #111827; margin-bottom: 4px;">{{ $totalProjects ?? 0 }}</div>
                <div style="font-size: 13px; color: #6B7280;">Total Projects</div>
            </div>

            <!-- Card 2 - Total Messages -->
            <div style="background: white; border-radius: 18px; padding: 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
                    <div style="width: 40px; height: 40px; background: #F0FDF4; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="1.5"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: #111827; margin-bottom: 4px;">{{ $totalMessages ?? 0 }}</div>
                <div style="font-size: 13px; color: #6B7280;">Total Messages</div>
            </div>

            <!-- Card 3 - Total Testimonials -->
            <div style="background: white; border-radius: 18px; padding: 18px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
                    <div style="width: 40px; height: 40px; background: #FEFCE8; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EAB308" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                </div>
                <div style="font-size: 28px; font-weight: 700; color: #111827; margin-bottom: 4px;">{{ $totalTestimonials ?? 0 }}</div>
                <div style="font-size: 13px; color: #6B7280;">Total Testimonials</div>
            </div>
        </div>

        <!-- Audience Analytics Line Chart - Simplified -->
        <div style="background: white; border-radius: 20px; padding: 24px; margin-bottom: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 20px;">
                <div>
                    <h2 style="font-size: 18px; font-weight: 600; color: #111827; margin: 0;">Audience Analytics</h2>
                    <p style="font-size: 13px; color: #6B7280; margin: 4px 0 0;">Website visitor trends over time</p>
                </div>
                <div style="display: flex; gap: 8px;">
                    <div style="width: 10px; height: 10px; background: #10B981; border-radius: 50%; animation: gentlePulse 3s ease-in-out infinite;"></div>
                    <span style="font-size: 11px; color: #6B7280;">Live Updates</span>
                </div>
            </div>
            
            <!-- Line Chart SVG -->
            <div style="position: relative; padding: 10px 0 5px; width: 100%; overflow-x: auto;">
                <svg width="100%" height="200" viewBox="0 0 800 180" preserveAspectRatio="xMidYMid meet" style="min-width: 600px;">
                    <!-- Grid lines -->
                    <line x1="40" y1="150" x2="760" y2="150" stroke="#E5E7EB" stroke-width="1" stroke-dasharray="4"/>
                    <line x1="40" y1="110" x2="760" y2="110" stroke="#E5E7EB" stroke-width="1" stroke-dasharray="4"/>
                    <line x1="40" y1="70" x2="760" y2="70" stroke="#E5E7EB" stroke-width="1" stroke-dasharray="4"/>
                    <line x1="40" y1="30" x2="760" y2="30" stroke="#E5E7EB" stroke-width="1" stroke-dasharray="4"/>
                    
                    <!-- Y-axis labels -->
                    <text x="30" y="154" font-size="10" fill="#9CA3AF">0</text>
                    <text x="30" y="114" font-size="10" fill="#9CA3AF">50</text>
                    <text x="30" y="74" font-size="10" fill="#9CA3AF">100</text>
                    <text x="30" y="38" font-size="10" fill="#9CA3AF">150</text>
                    
                    <!-- Line Path -->
                    <polyline points="70,145 170,120 270,135 370,85 470,100 570,55 670,70 760,40" 
                        fill="none" stroke="#3B82F6" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                    
                    <!-- Area fill -->
                    <defs>
                        <linearGradient id="areaGradient" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" style="stop-color:#3B82F6;stop-opacity:0.12" />
                            <stop offset="100%" style="stop-color:#3B82F6;stop-opacity:0" />
                        </linearGradient>
                    </defs>
                    <polygon points="70,145 170,120 270,135 370,85 470,100 570,55 670,70 760,40 760,150 70,150" 
                        fill="url(#areaGradient)"/>
                    
                    <!-- Data points -->
                    <circle cx="70" cy="145" r="3.5" fill="#3B82F6" stroke="white" stroke-width="2"/>
                    <circle cx="170" cy="120" r="3.5" fill="#3B82F6" stroke="white" stroke-width="2"/>
                    <circle cx="270" cy="135" r="3.5" fill="#3B82F6" stroke="white" stroke-width="2"/>
                    <circle cx="370" cy="85" r="3.5" fill="#3B82F6" stroke="white" stroke-width="2"/>
                    <circle cx="470" cy="100" r="3.5" fill="#3B82F6" stroke="white" stroke-width="2"/>
                    <circle cx="570" cy="55" r="3.5" fill="#3B82F6" stroke="white" stroke-width="2"/>
                    <circle cx="670" cy="70" r="3.5" fill="#3B82F6" stroke="white" stroke-width="2"/>
                    <circle cx="760" cy="40" r="3.5" fill="#3B82F6" stroke="white" stroke-width="2"/>
                    
                    <!-- X-axis labels -->
                    <text x="70" y="168" font-size="10" fill="#9CA3AF" text-anchor="middle">Week 1</text>
                    <text x="170" y="168" font-size="10" fill="#9CA3AF" text-anchor="middle">Week 2</text>
                    <text x="270" y="168" font-size="10" fill="#9CA3AF" text-anchor="middle">Week 3</text>
                    <text x="370" y="168" font-size="10" fill="#9CA3AF" text-anchor="middle">Week 4</text>
                    <text x="470" y="168" font-size="10" fill="#9CA3AF" text-anchor="middle">Week 5</text>
                    <text x="570" y="168" font-size="10" fill="#9CA3AF" text-anchor="middle">Week 6</text>
                    <text x="670" y="168" font-size="10" fill="#9CA3AF" text-anchor="middle">Week 7</text>
                    <text x="760" y="168" font-size="10" fill="#9CA3AF" text-anchor="middle">Week 8</text>
                </svg>
            </div>
            
            <!-- Chart Stats -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-top: 20px; padding-top: 16px; border-top: 1px solid #F3F4F6;">
                <div style="text-align: center; flex: 1;">
                    <span style="font-size: 11px; color: #6B7280;">Total Visitors</span>
                    <div style="font-size: 20px; font-weight: 700; color: #111827;">2,847</div>
                </div>
                <div style="text-align: center; flex: 1;">
                    <span style="font-size: 11px; color: #6B7280;">Avg. Weekly</span>
                    <div style="font-size: 20px; font-weight: 700; color: #111827;">356</div>
                </div>
                <div style="text-align: center; flex: 1;">
                    <span style="font-size: 11px; color: #6B7280;">Growth</span>
                    <div style="font-size: 20px; font-weight: 700; color: #10B981;">+24%</div>
                </div>
                <div style="display: flex; align-items: center; justify-content: center; gap: 8px; flex: 1;">
                    <div style="width: 10px; height: 10px; background: #3B82F6; border-radius: 50%; animation: gentlePulse 3s ease-in-out infinite;"></div>
                    <span style="font-size: 11px; color: #6B7280;">Live Data</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions Card with Proper Routes -->
        <div style="background: white; border-radius: 20px; padding: 24px; margin-bottom: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB;">
            <h2 style="font-size: 18px; font-weight: 600; color: #111827; margin: 0 0 20px 0;">Quick Actions</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                <a href="{{ route('admin.projects.create') }}" style="display: flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 20px; background: #1a1a1a; border-radius: 40px; text-decoration: none; color: white; font-size: 14px; font-weight: 500; transition: all 0.2s; text-align: center;" onmouseover="this.style.background='#2d2d2d'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='#1a1a1a'; this.style.transform='translateY(0)';">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 4v16M4 12h16"/></svg>
                    Add New Project
                </a>
                
                <a href="{{ route('admin.testimonials.create') }}" style="display: flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 20px; background: white; color: #111827; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; border: 1px solid #E5E7EB; text-align: center;" onmouseover="this.style.background='#F9FAFB'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='white'; this.style.transform='translateY(0)';">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#EAB308" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    Add Testimonial
                </a>
                
                <a href="{{ route('admin.messages.index') }}" style="display: flex; align-items: center; justify-content: center; gap: 10px; padding: 14px 20px; background: white; color: #111827; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; border: 1px solid #E5E7EB; text-align: center;" onmouseover="this.style.background='#F9FAFB'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='white'; this.style.transform='translateY(0)';">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    View Messages
                </a>
            </div>
        </div>

        <!-- Smooth Animation Keyframes -->
        <style>
            @keyframes gentlePulse {
                0% { opacity: 0.4; transform: scale(1); }
                50% { opacity: 1; transform: scale(1.1); }
                100% { opacity: 0.4; transform: scale(1); }
            }
            
            @media (max-width: 1024px) {
                div[style*="grid-template-columns: repeat(3, 1fr)"] {
                    grid-template-columns: repeat(2, 1fr) !important;
                    gap: 16px !important;
                }
            }
            
            @media (max-width: 640px) {
                div[style*="grid-template-columns: repeat(3, 1fr)"] {
                    grid-template-columns: 1fr !important;
                    gap: 12px !important;
                }
                
                div[style*="padding: 0 24px"] {
                    padding: 0 16px !important;
                }
                
                div[style*="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap"] {
                    flex-direction: column;
                    align-items: flex-start !important;
                }
                
                div[style*="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr))"] {
                    grid-template-columns: 1fr !important;
                }
                
                a[style*="border-radius: 40px"] {
                    width: 100%;
                    justify-content: center;
                }
                
                div[style*="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-top: 20px"] {
                    flex-direction: column;
                    gap: 12px !important;
                }
                
                div[style*="text-align: center; flex: 1"] {
                    width: 100%;
                }
            }
            
            @media (max-width: 480px) {
                h1 {
                    font-size: 22px !important;
                }
                
                div[style*="border-radius: 18px"] {
                    border-radius: 14px !important;
                }
                
                div[style*="font-size: 28px"] {
                    font-size: 24px !important;
                }
            }
        </style>

    </div>

    <script>
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        const dateElement = document.getElementById('currentDate');
        if (dateElement) {
            dateElement.innerText = new Date().toLocaleDateString('US-en', options);
        }
    </script>
</x-app-layout>