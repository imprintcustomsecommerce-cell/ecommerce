@extends('layouts.store')

@section('title', 'FAQs — Imprint Customs')

@push('styles')
<style>
    .faq-section{max-width:880px;margin:60px auto 40px;padding:0 24px}

    .faq-search{position:relative;max-width:500px;margin:0 auto 40px}
    .faq-search input{width:100%;padding:14px 18px 14px 46px;border:1.5px solid var(--line);border-radius:14px;font-size:15px;font-family:var(--font);transition:border-color .15s,box-shadow .15s;background:#fff}
    .faq-search input:focus{outline:none;border-color:var(--gold);box-shadow:0 0 0 3px rgba(165,124,76,.12)}
    .faq-search .search-icon{position:absolute;left:16px;top:50%;transform:translateY(-50%);font-size:1.1rem;color:#999;pointer-events:none}
    .faq-search .clear-btn{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;font-size:1.2rem;color:#999;cursor:pointer;display:none;padding:4px}
    .faq-no-results{text-align:center;padding:40px;color:#888;font-size:1rem;display:none}

    .faq-category{font-size:.72rem;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:var(--gold);margin:44px 0 6px;padding-bottom:8px;border-bottom:2px solid #f0ece4}
    .faq-category:first-child{margin-top:0}
    .faq-item{border-bottom:1px solid var(--line);overflow:hidden}
    .faq-item.hidden{display:none}
    .faq-q{font-size:1.04rem;font-weight:600;cursor:pointer;display:flex;justify-content:space-between;align-items:center;padding:20px 0;gap:16px;user-select:none;transition:color .15s}
    .faq-q:hover{color:var(--gold)}
    .faq-tog{font-size:1.4rem;font-weight:300;color:var(--gold);flex-shrink:0;transition:transform .3s;line-height:1}
    .faq-item.open .faq-tog{transform:rotate(45deg)}
    .faq-a{max-height:0;overflow:hidden;transition:max-height .35s ease,padding .35s ease;padding:0 0 0;font-size:.94rem;line-height:1.8;color:#444}
    .faq-item.open .faq-a{max-height:1200px;padding:0 0 24px}
    .faq-a a{color:var(--gold);font-weight:600;text-decoration:none}
    .faq-a a:hover{text-decoration:underline}
    .faq-a ol,.faq-a ul{margin:8px 0 0;padding-left:22px}
    .faq-a li{margin-bottom:8px}
    .faq-a strong{color:#222}
    .faq-note{background:#fef9f0;border-left:4px solid var(--gold);padding:10px 16px;border-radius:0 10px 10px 0;margin-top:14px;font-size:.88rem}
    .reseller-region{font-size:.8rem;font-weight:700;color:var(--gold);text-transform:uppercase;letter-spacing:1px;margin:18px 0 8px}
    .reseller-list{list-style:none!important;padding-left:0!important;margin-top:0!important}
    .reseller-list li{padding:8px 0;border-bottom:1px dashed #eee;font-size:.9rem;color:#444}
    .reseller-list li strong{display:block;color:#222;margin-bottom:2px}
</style>
@endpush

@section('content')
<div class="page-hero">
    <h1>Frequently Asked Questions</h1>
    <p>Everything you need to know about ordering, shipping, returns, and where to find us.</p>
</div>

<div class="faq-section">

    <div class="faq-search">
        <span class="search-icon">🔍</span>
        <input type="text" id="faqSearch" placeholder="Search FAQs... (e.g. shipping, returns, size)">
        <button class="clear-btn" id="faqClear">&times;</button>
    </div>
    <div class="faq-no-results" id="faqNoResults">No questions match your search. Try different keywords.</div>

    <div class="faq-category">Ordering Online</div>

    <div class="faq-item">
        <div class="faq-q">How do I place an order? <span class="faq-tog">+</span></div>
        <div class="faq-a">
            <ol>
                <li>Go to <strong>COLLECTION</strong> to browse all available products.</li>
                <li><strong>ADD TO CART</strong> the product/s that you wish to buy.</li>
                <li>Once satisfied with your order/s, click the shopping bag icon and proceed to <strong>CHECKOUT</strong>.</li>
                <li>Input your email address and the necessary information in the <strong>SHIPPING ADDRESS</strong> section.</li>
                <li>Proceed to <strong>CONTINUE TO SHIPPING</strong>.</li>
                <li>For payment you have two options — pay using your <strong>credit/debit card</strong> or <strong>GCash</strong>.</li>
                <li>Click <strong>COMPLETE ORDER</strong> once you've chosen your mode of payment.</li>
                <li>Please take note of your order number.</li>
                <li>You will receive updates regarding your order/s through email.</li>
            </ol>
            <div class="faq-note">More questions? Contact customer service at <a href="tel:+639171336688">0917-133-6688</a> or email <a href="mailto:imprint.customs@gmail.com">imprint.customs@gmail.com</a>.</div>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Where's the size chart? <span class="faq-tog">+</span></div>
        <div class="faq-a">The size chart is included in the photo carousel when you view the product you want to purchase. We also have a dedicated <a href="{{ url('/sizechart') }}">Size Chart page</a>.</div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Do you accept international orders? <span class="faq-tog">+</span></div>
        <div class="faq-a">Yes. Just follow the same steps on how to order online, and we'll ship internationally via DHL.</div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Why is the shirt/size I want not shown or available on the website? <span class="faq-tog">+</span></div>
        <div class="faq-a">If a particular size or design isn't listed, it means it's currently not available — but it can reappear on our website. There's also a big chance we still have it in stock at the Flagship Store, so come and visit us!</div>
    </div>

    <div class="faq-category">Shipping & Delivery</div>

    <div class="faq-item">
        <div class="faq-q">What courier do you use when shipping items within the country? <span class="faq-tog">+</span></div>
        <div class="faq-a">We use <strong>Lalamove</strong> within Metro Manila, <strong>LBC or J&amp;T</strong> for transactions outside Metro Manila, and <strong>DHL</strong> for international shipping.</div>
    </div>

    <div class="faq-item">
        <div class="faq-q">How much is the shipping fee? <span class="faq-tog">+</span></div>
        <div class="faq-a">The shipping fee depends on the quantity and weight of the order. The initial delivery price may vary depending on the weight of the item(s) and its location.</div>
    </div>

    <div class="faq-item">
        <div class="faq-q">How many days will it take to receive my order(s)? <span class="faq-tog">+</span></div>
        <div class="faq-a">
            You can expect your order to be delivered within <strong>7–14 working days</strong> from the date of receiving your email confirmation. You may track your orders through the email confirmation sent to you.
            <div class="faq-note">⚠️ Your orders may take longer than expected during peak season.</div>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">I still haven't received my shipment. What do I do? <span class="faq-tog">+</span></div>
        <div class="faq-a">We can help you track your parcels and monitor their current location after the order is dispatched — but the actual delivery date is outside our control. In this case, please verify the parcel and follow up directly with the selected courier.</div>
    </div>

    <div class="faq-category">Returns & Policy</div>

    <div class="faq-item">
        <div class="faq-q">What is your Return &amp; Exchange Policy? <span class="faq-tog">+</span></div>
        <div class="faq-a">
            Generally, only defective items or wrong order/s sent by our staff may be exchanged within <strong>7 days</strong> after receiving the item/s. Reasonable cases like wrong sizing can be an exception to the rule.<br><br>
            Once orders are confirmed, we can no longer cancel them. <strong>We do not accept refunds.</strong>
        </div>
    </div>

    <div class="faq-category">Stores & Resellers</div>

    <div class="faq-item">
        <div class="faq-q">Where is your Flagship Store located? What are your store hours? <span class="faq-tog">+</span></div>
        <div class="faq-a">
            <strong>Imprint Customs HQ</strong> — 322-B Marcos Highway, Brgy. Mayamot, Antipolo City (searchable on Waze / Google Maps).<br><br>
            <strong>Store hours:</strong><br>
            Monday – Thursday: 9:00 AM – 9:00 PM<br>
            Friday – Sunday: 8:00 AM – 10:00 PM
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Are there other stores that carry Imprint Customs products? <span class="faq-tog">+</span></div>
        <div class="faq-a">
            Here is the list of our official resellers:

            <div class="reseller-region">Luzon Area</div>
            <ul class="reseller-list">
                <li><strong>Bike Buddies</strong> Unit 3 SDV Building, Maharlika Highway, Bitas, Cabanatuan City</li>
                <li><strong>Biker's Point Clothing</strong> San Sebastian Purok 5, Batangas City (in front of Fox Fuel, beside MC Motor-shop)</li>
                <li><strong>DC Moto Philippines</strong> Banga 2nd, Plaridel, Bulacan 3004</li>
                <li><strong>MoonCycle Motoshop</strong> Lynderson Arcade, Maharlika Highway, San Pablo City, Laguna</li>
                <li><strong>OMGears</strong> San Jose, Candon City, Ilocos Sur</li>
                <li><strong>Reed For Speed</strong> Bancal Extension, McArthur Highway, Meycauayan City, Bulacan (in front of LEMIZ Gas Station)</li>
                <li><strong>Tugpak Concept Store</strong> Highway, Brgy. Macasanda, Gabaldon, Nueva Ecija</li>
            </ul>

            <div class="reseller-region">Metro Manila Area</div>
            <ul class="reseller-list">
                <li><strong>BryBikes Lifestyle</strong> 329-L Tandang Sora Avenue, Brgy. Pasong Tamo, Quezon City</li>
                <li><strong>BogusMan Helmet and Riding Gears</strong> B64 L4 A. Bonifacio St., Upper Bicutan, Taguig City</li>
                <li><strong>CipherMoto</strong> Lapu-Lapu Avenue, Thin Shell House, Dagat-Dagatan, Caloocan City</li>
                <li><strong>House Of Iskramboys</strong> H12 Lapu-Lapu St., Dagat-Dagatan, Caloocan City</li>
                <li><strong>Starbike</strong> Lower Ground Floor, 1013 Festival Mall, Alabang, Muntinlupa</li>
                <li><strong>MotoCoach Moto Gears and Accessories</strong> Unit F 51-71 McArthur Highway, Marulas, Valenzuela</li>
                <li><strong>Moto Project</strong> 102 Katipunan St., Brgy. Concepcion Uno, Marikina City</li>
                <li><strong>VRS Motorrad Gear and Apparel</strong> 158-C D. Tuazon St. cor. Don Manuel St., Santa Mesa Heights, Quezon City</li>
            </ul>

            <div class="reseller-region">Visayas Area</div>
            <ul class="reseller-list">
                <li><strong>Jus10 Motogears</strong> Radial Road, before New Lanit Bridge, Iloilo City</li>
            </ul>
        </div>
    </div>

    <div class="faq-category">Contact & Custom Orders</div>

    <div class="faq-item">
        <div class="faq-q">How do I contact you? <span class="faq-tog">+</span></div>
        <div class="faq-a">
            <ul>
                <li><strong>Sponsorships &amp; partnerships:</strong> <a href="mailto:marketing@imprintcustoms.ph">marketing@imprintcustoms.ph</a></li>
                <li><strong>General concerns / customer service:</strong> <a href="mailto:imprint.customs@gmail.com">imprint.customs@gmail.com</a> or <a href="mailto:sales@imprintcustoms.ph">sales@imprintcustoms.ph</a></li>
                <li><strong>Product inquiries / orders placed:</strong> <a href="mailto:imprint.customs@gmail.com">imprint.customs@gmail.com</a> or <a href="mailto:imprintcustoms.thestore@gmail.com">imprintcustoms.thestore@gmail.com</a></li>
                <li><strong>Business proposals &amp; sales reports:</strong> <a href="mailto:marketing@imprintcustoms.ph">marketing@imprintcustoms.ph</a></li>
                <li><strong>Customized merch inquiries:</strong> <a href="mailto:sales@imprintcustoms.ph">sales@imprintcustoms.ph</a></li>
                <li><strong>Store merch inquiries:</strong> <a href="mailto:imprintcustoms.thestore@gmail.com">imprintcustoms.thestore@gmail.com</a></li>
            </ul>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-q">I have a design and want to make it a reality — can you help? <span class="faq-tog">+</span></div>
        <div class="faq-a">Yes! Please call us at <a href="tel:+639179773485">0917-977-3485</a> / <a href="tel:+639171336688">0917-133-6688</a> or email <a href="mailto:sales@imprintcustoms.ph?subject=Customized%20Inquiry">sales@imprintcustoms.ph</a>. You can also see our full process on the <a href="{{ url('/customized') }}">Customized Merch page</a>.</div>
    </div>

    <div class="faq-item">
        <div class="faq-q">Can I get free stickers? <span class="faq-tog">+</span></div>
        <div class="faq-a">Yes! Every time you buy Imprint Customs merchandise — online, during events, or at our Flagship Store — you'll receive a free sticker. 🎉</div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.faq-q').forEach(q => {
    q.addEventListener('click', () => {
        const item = q.closest('.faq-item');
        const wasOpen = item.classList.contains('open');
        item.classList.toggle('open');
        if (!wasOpen) {
            document.querySelectorAll('.faq-item.open').forEach(other => {
                if (other !== item) other.classList.remove('open');
            });
        }
    });
});

// search/filter
const searchInput = document.getElementById('faqSearch');
const clearBtn = document.getElementById('faqClear');
const noResults = document.getElementById('faqNoResults');
const items = document.querySelectorAll('.faq-item');
const categories = document.querySelectorAll('.faq-category');

searchInput.addEventListener('input', () => {
    const q = searchInput.value.trim().toLowerCase();
    clearBtn.style.display = q ? 'block' : 'none';
    let visible = 0;
    items.forEach(item => {
        const text = item.textContent.toLowerCase();
        const match = !q || text.includes(q);
        item.classList.toggle('hidden', !match);
        if (match) visible++;
        if (match && q) item.classList.add('open');
        else if (q) item.classList.remove('open');
    });
    categories.forEach(cat => {
        let next = cat.nextElementSibling;
        let hasVisible = false;
        while (next && !next.classList.contains('faq-category')) {
            if (next.classList.contains('faq-item') && !next.classList.contains('hidden')) hasVisible = true;
            next = next.nextElementSibling;
        }
        cat.style.display = hasVisible ? '' : 'none';
    });
    noResults.style.display = visible === 0 ? 'block' : 'none';
});
clearBtn.addEventListener('click', () => {
    searchInput.value = '';
    searchInput.dispatchEvent(new Event('input'));
    searchInput.focus();
});
</script>
@endpush
