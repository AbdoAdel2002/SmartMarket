<div style="display: flex; align-items: center; gap: 0.75rem; width: 100%;">
    {{-- Icon part (Always visible, fits perfectly in collapsed state) --}}
    <div style="flex-shrink: 0; display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 8px; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="#ffffff" viewBox="0 0 16 16">
            <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1zm3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4h-3.5z"/>
        </svg>
    </div>
    
    {{-- Text part (Hides gracefully when sidebar shrinks) --}}
    <div style="white-space: nowrap; font-size: 1.3rem; font-weight: 900; letter-spacing: -0.025em; line-height: 1; overflow: hidden; text-overflow: ellipsis;">
        <span style="color: inherit;">Market</span> 
        <span style="color: #f59e0b;">Hub</span>
    </div>
</div>
