<x-app-layout>
    <!-- Testimonials Management - Full Width Content -->
    <div style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; width: 100%; margin: 0; padding: 0;">

        <!-- Main Content Container - Takes Full Remaining Width -->
        <div style="padding: 28px 32px 48px 32px; max-width: 100%;">

            <!-- Header Section -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 32px;">
                <div>
                    <h1 style="font-size: clamp(24px, 5vw, 28px); font-weight: 600; color: #111827; margin: 0 0 6px 0;">Testimonials Management</h1>
                    <p style="font-size: 14px; color: #6B7280; margin: 0;">Manage client feedback and showcase social proof on your portfolio.</p>
                </div>
                <a href="{{ route('admin.testimonials.create') }}" style="display: flex; align-items: center; gap: 8px; background: #1a1a1a; color: white; padding: 10px 20px; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500; transition: all 0.2s; white-space: nowrap;" onmouseover="this.style.background='#2d2d2d'; this.style.transform='translateY(-2px)';" onmouseout="this.style.background='#1a1a1a'; this.style.transform='translateY(0)';">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M12 4v16M4 12h16"/></svg>
                    Add New Testimonial
                </a>
            </div>

            <!-- Stats Cards Row - Full Width Grid -->
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-bottom: 32px;">
                
                <!-- Card 1 - Total Testimonials -->
                <div style="background: white; border-radius: 20px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB; transition: all 0.2s ease;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
                        <div style="width: 44px; height: 44px; background: #EFF6FF; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        </div>
                    </div>
                    <div style="font-size: 30px; font-weight: 700; color: #111827; margin-bottom: 4px;">{{ $totalTestimonials ?? 0 }}</div>
                    <div style="font-size: 14px; color: #6B7280;">Total Testimonials</div>
                    <div style="font-size: 12px; color: #10B981; margin-top: 8px;">Building social proof</div>
                </div>

                <!-- Card 2 - Average Rating -->
                <div style="background: white; border-radius: 20px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB; transition: all 0.2s ease;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
                        <div style="width: 44px; height: 44px; background: #FEFCE8; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#EAB308" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        </div>
                    </div>
                    <div style="font-size: 30px; font-weight: 700; color: #111827; margin-bottom: 4px;">{{ $averageRating ?? 4.9 }}</div>
                    <div style="font-size: 14px; color: #6B7280;">Average Rating</div>
                    <div style="font-size: 12px; color: #EAB308; margin-top: 8px;">★★★★★ {{ $averageRating ?? 4.9 }} / 5.0</div>
                </div>

                <!-- Card 3 - Featured Count -->
                <div style="background: white; border-radius: 20px; padding: 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB; transition: all 0.2s ease;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
                        <div style="width: 44px; height: 44px; background: #F0FDF4; border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#10B981" stroke-width="1.5"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        </div>
                    </div>
                    <div style="font-size: 30px; font-weight: 700; color: #111827; margin-bottom: 4px;">{{ $featuredCount ?? 0 }}</div>
                    <div style="font-size: 14px; color: #6B7280;">Featured on Homepage</div>
                    <div style="font-size: 12px; color: #10B981; margin-top: 8px;">Showcased publicly</div>
                </div>
            </div>

            <!-- Search + Filter Section - Full Width -->
            <div style="background: white; border-radius: 20px; padding: 24px; margin-bottom: 32px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB;">
                <div style="display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-end;">
                    <!-- Search Input -->
                    <div style="flex: 2; min-width: 220px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #6B7280; margin-bottom: 8px;">Search Testimonials</label>
                        <div style="position: relative;">
                            <svg style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px;" viewBox="0 0 24 24" fill="none" stroke="#9CA3AF" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="M21 21l-6-6"/></svg>
                            <input type="text" placeholder="Search by name or company..." style="width: 100%; padding: 12px 12px 12px 42px; border: 1px solid #E5E7EB; border-radius: 14px; font-size: 14px; outline: none; transition: all 0.2s; font-family: inherit;" onfocus="this.style.borderColor='#3B82F6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.1)';" onblur="this.style.borderColor='#E5E7EB'; this.style.boxShadow='none';">
                        </div>
                    </div>
                    <!-- Rating Filter -->
                    <div style="flex: 1; min-width: 150px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #6B7280; margin-bottom: 8px;">Rating</label>
                        <select style="width: 100%; padding: 12px; border: 1px solid #E5E7EB; border-radius: 14px; font-size: 14px; background: white; cursor: pointer; outline: none; font-family: inherit;" onfocus="this.style.borderColor='#3B82F6';" onblur="this.style.borderColor='#E5E7EB';">
                            <option>All Ratings</option>
                            <option>5 Stars ★★★★★</option>
                            <option>4 Stars ★★★★☆</option>
                            <option>3 Stars ★★★☆☆</option>
                            <option>2 Stars ★★☆☆☆</option>
                            <option>1 Star ★☆☆☆☆</option>
                        </select>
                    </div>
                    <!-- Status Filter -->
                    <div style="flex: 1; min-width: 150px;">
                        <label style="display: block; font-size: 12px; font-weight: 600; color: #6B7280; margin-bottom: 8px;">Status</label>
                        <select style="width: 100%; padding: 12px; border: 1px solid #E5E7EB; border-radius: 14px; font-size: 14px; background: white; cursor: pointer; outline: none; font-family: inherit;" onfocus="this.style.borderColor='#3B82F6';" onblur="this.style.borderColor='#E5E7EB';">
                            <option>All</option>
                            <option>Published</option>
                            <option>Draft</option>
                            <option>Featured</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Testimonials Grid - Responsive Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(360px, 1fr)); gap: 24px; margin-bottom: 40px;">
                
                @if ($testimonials->isNotEmpty())
    @foreach ($testimonials as $testimonial)
    <div style="background: white; border-radius: 24px; overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border: 1px solid #E5E7EB; transition: all 0.3s ease; cursor: pointer; margin-bottom: 20px;" 
         onmouseover="this.style.transform='translateY(-6px)'; this.style.boxShadow='0 20px 30px rgba(0,0,0,0.08)';" 
         onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 1px 3px rgba(0,0,0,0.05)';">
        <div style="padding: 24px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <div style="width: 52px; height: 52px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 18px;">
                        {{ substr($testimonial->name, 0, 2) }}
                    </div>
                    <div>
                        <div style="font-weight: 600; color: #111827; font-size: 16px;">{{ $testimonial->name }}</div>
                        <div style="font-size: 13px; color: #6B7280;">{{ $testimonial->role }}</div>
                    </div>
                </div>
                <div style="display: flex; gap: 3px;">
                    @for($i=0; $i<5; $i++)
                        <span style="color: #FBBF24; font-size: 14px;">★</span>
                    @endfor
                </div>
            </div>
            
            <p style="font-size: 14px; color: #4B5563; line-height: 1.6; margin: 0 0 20px 0;">{{ $testimonial->message }}</p>
            
            <div style="display: flex; justify-content: space-between; align-items: center; padding-top: 16px; border-top: 1px solid #F3F4F6;">
                <div style="display: flex; gap: 8px;">
                    <span style="background: #E8F9EF; color: #10B981; padding: 4px 12px; border-radius: 30px; font-size: 11px; font-weight: 500;">Published</span>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <a href="{{ route('admin.testimonials.edit', $testimonial->id) }}" 
                       style="padding: 8px 16px; background: #F3F4F6; border-radius: 40px; text-decoration: none; font-size: 12px; color: #374151; font-weight: 500; transition: all 0.2s;">
                       Edit
                    </a>
                    
                    <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST" style="margin: 0; padding: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Are you sure you want to delete this testimonial?')" 
                                style="padding: 8px 16px; background: #FEE2E2; border-radius: 40px; border: none; cursor: pointer; text-decoration: none; font-size: 12px; color: #DC2626; font-weight: 500; transition: all 0.2s;">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
@else
    <p style="text-align: center; color: #6B7280; padding: 20px;">No testimonials found.</p>
@endif
                
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div style="display: none; text-align: center; padding: 60px 20px; background: white; border-radius: 28px; margin-bottom: 40px; border: 1px solid #E5E7EB;" id="emptyState">
                <div style="font-size: 70px; margin-bottom: 20px;">⭐</div>
                <h3 style="font-size: 20px; font-weight: 500; color: #111827; margin: 0 0 10px 0;">No Testimonials Yet</h3>
                <p style="font-size: 14px; color: #6B7280; margin: 0 0 28px 0;">Get started by adding your first client testimonial.</p>
                <a href="{{ route('admin.testimonials.create') }}" style="display: inline-block; background: #1a1a1a; color: white; padding: 12px 28px; border-radius: 40px; text-decoration: none; font-size: 14px; font-weight: 500;">➕ Add New Testimonial</a>
            </div>

            <!-- Pagination -->
            <div style="display: flex; justify-content: center; gap: 10px; margin-top: 20px; margin-bottom: 20px;">
                <a href="#" style="padding: 8px 16px; background: white; border: 1px solid #E5E7EB; border-radius: 12px; text-decoration: none; font-size: 13px; color: #6B7280; transition: all 0.2s;" onmouseover="this.style.background='#F9FAFB';">Previous</a>
                <a href="#" style="padding: 8px 16px; background: #1a1a1a; border-radius: 12px; text-decoration: none; font-size: 13px; color: white;">1</a>
                <a href="#" style="padding: 8px 16px; background: white; border: 1px solid #E5E7EB; border-radius: 12px; text-decoration: none; font-size: 13px; color: #6B7280;">2</a>
                <a href="#" style="padding: 8px 16px; background: white; border: 1px solid #E5E7EB; border-radius: 12px; text-decoration: none; font-size: 13px; color: #6B7280;">3</a>
                <a href="#" style="padding: 8px 16px; background: white; border: 1px solid #E5E7EB; border-radius: 12px; text-decoration: none; font-size: 13px; color: #6B7280;">Next</a>
            </div>

        </div>

        <!-- Responsive Styles -->
        <style>
            @media (max-width: 1024px) {
                div[style*="grid-template-columns: repeat(3, 1fr)"] {
                    grid-template-columns: repeat(2, 1fr) !important;
                    gap: 20px !important;
                }
                div[style*="grid-template-columns: repeat(auto-fill, minmax(360px, 1fr))"] {
                    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)) !important;
                }
                div[style*="padding: 28px 32px 48px 32px"] {
                    padding: 24px 24px 40px 24px !important;
                }
            }
            @media (max-width: 768px) {
                div[style*="grid-template-columns: repeat(3, 1fr)"] {
                    grid-template-columns: 1fr !important;
                    gap: 16px !important;
                }
                div[style*="grid-template-columns: repeat(auto-fill, minmax(360px, 1fr))"] {
                    grid-template-columns: 1fr !important;
                }
                div[style*="padding: 28px 32px 48px 32px"] {
                    padding: 20px 20px 32px 20px !important;
                }
                div[style*="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px"] {
                    flex-direction: column;
                    gap: 12px;
                }
                div[style*="display: flex; justify-content: space-between; align-items: center; padding-top: 16px"] {
                    flex-direction: column;
                    gap: 12px;
                    align-items: flex-start !important;
                }
                div[style*="display: flex; gap: 10px"] {
                    width: 100%;
                    justify-content: flex-start;
                }
            }
            @media (max-width: 480px) {
                div[style*="padding: 28px 32px 48px 32px"] {
                    padding: 16px 16px 24px 16px !important;
                }
                div[style*="display: flex; flex-wrap: wrap; gap: 20px"] {
                    gap: 16px !important;
                }
                div[style*="flex: 2; min-width: 220px"] {
                    min-width: 100% !important;
                }
                div[style*="flex: 1; min-width: 150px"] {
                    min-width: 100% !important;
                }
            }
        </style>

    </div>
</x-app-layout>