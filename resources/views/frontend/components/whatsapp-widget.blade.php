@php
    $whatsapp = \App\Models\Setting::getVal('contact.whatsapp');
@endphp
@if(!empty($whatsapp))
    @php
        $waNumber = preg_replace('/[^0-9\+]/', '', $whatsapp);
    @endphp
    <a href="https://wa.me/{{ $waNumber }}" target="_blank" class="whatsapp-widget" title="Chat with us on WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
            <path d="M11.996 0a11.996 11.996 0 00-10.373 17.97L0 24l6.195-1.624A11.996 11.996 0 1011.996 0zm0 21.992a9.996 9.996 0 01-5.1-1.393l-.365-.216-3.791.993 1.01-3.69-.237-.376A9.996 9.996 0 1111.996 21.992zm5.498-7.525c-.302-.15-1.786-.883-2.063-.984-.277-.101-.479-.151-.68.151-.202.302-.781.984-.957 1.185-.176.202-.353.227-.655.076-.302-.151-1.275-.47-2.43-1.5-.9-1.002-1.507-2.24-1.684-2.542-.176-.303-.019-.467.132-.618.136-.136.302-.353.453-.529.151-.176.202-.302.302-.504.101-.202.05-.378-.025-.529-.076-.151-.68-1.637-.932-2.241-.246-.59-.496-.51-.68-.52-.176-.01-.378-.01-.58-.01-.202 0-.529.076-.806.378-.277.302-1.058 1.033-1.058 2.52 0 1.487 1.083 2.924 1.234 3.125.151.202 2.13 3.252 5.158 4.557.72.311 1.282.497 1.723.636.723.23 1.381.197 1.901.12.583-.086 1.786-.73 2.038-1.436.252-.705.252-1.31.176-1.436-.076-.126-.277-.202-.579-.353z"/>
        </svg>
    </a>

    <style>
        .whatsapp-widget {
            position: fixed;
            bottom: 25px;
            right: 25px;
            width: 60px;
            height: 60px;
            background-color: #25D366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            z-index: 99999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .whatsapp-widget:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 14px rgba(0,0,0,0.25);
            color: #fff;
        }
        .whatsapp-widget svg {
            width: 35px;
            height: 35px;
            fill: #fff;
        }
        
        /* Adjust for RTL */
        html[dir="rtl"] .whatsapp-widget {
            right: auto;
            left: 25px;
        }
    </style>
@endif
