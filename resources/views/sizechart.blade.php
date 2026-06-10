@extends('layouts.store')

@section('title', 'Size Chart — Imprint Customs')

@push('styles')
<style>
    .size-section{max-width:1000px;margin:60px auto 80px;padding:0 40px}
    .tabs{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:40px;justify-content:center}
    .tab-btn{background:#f0f0f0;border:none;padding:10px 22px;border-radius:60px;font-size:13px;font-weight:600;cursor:pointer;transition:all .2s;letter-spacing:.5px;text-transform:uppercase;font-family:var(--font)}
    .tab-btn.active{background:#000;color:#fff}
    .tab-btn:hover:not(.active){background:#e0e0e0}
    .tab-panel{display:none}
    .tab-panel.active{display:block}
    .panel-title{font-size:1.4rem;font-weight:700;margin-bottom:8px;color:var(--ink)}
    .panel-subtitle{font-size:.9rem;color:#777;margin-bottom:24px}
    .size-table-wrap{overflow-x:auto;border-radius:16px;box-shadow:0 2px 12px rgba(0,0,0,.06)}
    table{width:100%;border-collapse:collapse;font-size:.9rem;min-width:520px}
    thead tr{background:#111;color:#fff}
    th{padding:14px 18px;text-align:center;font-weight:600;font-size:.8rem;letter-spacing:.5px;text-transform:uppercase}
    td{padding:12px 18px;text-align:center;border-bottom:1px solid #f0f0f0;color:#333}
    tr:last-child td{border-bottom:none}
    tr:nth-child(even) td{background:#fafafa}
    tr:hover td{background:#f5f2ee}
    td:first-child{font-weight:700;background:#f8f8f8;color:#111}
    tr:nth-child(even) td:first-child{background:#f0f0f0}
    .group-head th{border-left:1px solid rgba(255,255,255,.15)}
    .group-head th:first-child{border-left:none}
    .note{background:#fef9f0;border-left:4px solid var(--gold);padding:16px 20px;border-radius:0 12px 12px 0;font-size:.9rem;color:#555;line-height:1.7;margin-top:28px}
    .note strong{color:var(--gold)}
    .note a{color:var(--gold);font-weight:600;text-decoration:none}
    @media(max-width:900px){.size-section{padding:0 24px}}
</style>
@endpush

@section('content')
<div class="page-hero">
    <h1>Size Chart</h1>
    <p>Find your perfect fit — all measurements are in inches (garment laid flat).</p>
</div>

<div class="size-section">

    <div class="tabs">
        <button class="tab-btn active" data-tab="longsleeve">Full Sublimation Longsleeves</button>
        <button class="tab-btn" data-tab="jersey">Basketball Jersey</button>
        <button class="tab-btn" data-tab="cotton">Cotton Tees</button>
        <button class="tab-btn" data-tab="oversized">Oversized Cotton Tees</button>
        <button class="tab-btn" data-tab="hoodie">Hoodie</button>
    </div>

    <div class="tab-panel active" id="tab-longsleeve">
        <div class="panel-title">Full Sublimation Longsleeves</div>
        <div class="panel-subtitle">Measurements in inches</div>
        <div class="size-table-wrap">
            <table>
                <thead><tr><th>Size</th><th>Chest</th><th>Shoulder</th><th>Length</th><th>Sleeve</th></tr></thead>
                <tbody>
                    <tr><td>3XS</td><td>17</td><td>14</td><td>24.5</td><td>21</td></tr>
                    <tr><td>2XS</td><td>18</td><td>14.5</td><td>25.5</td><td>21.5</td></tr>
                    <tr><td>XS</td><td>19</td><td>15.5</td><td>26.5</td><td>22.5</td></tr>
                    <tr><td>Small</td><td>19.5</td><td>16.5</td><td>27.5</td><td>23.5</td></tr>
                    <tr><td>Medium</td><td>20</td><td>17</td><td>28.5</td><td>25</td></tr>
                    <tr><td>Large</td><td>21</td><td>17.5</td><td>29.5</td><td>25.5</td></tr>
                    <tr><td>Extra Large</td><td>22</td><td>18</td><td>30.5</td><td>26.5</td></tr>
                    <tr><td>2XL</td><td>23</td><td>19</td><td>32</td><td>27</td></tr>
                    <tr><td>3XL</td><td>24</td><td>19</td><td>32</td><td>27</td></tr>
                    <tr><td>4XL</td><td>25</td><td>19</td><td>32</td><td>27</td></tr>
                    <tr><td>5XL</td><td>26</td><td>19</td><td>32</td><td>27</td></tr>
                    <tr><td>6XL</td><td>27</td><td>19</td><td>32</td><td>27</td></tr>
                    <tr><td>Free Size</td><td>29</td><td>20</td><td>32</td><td>33</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-panel" id="tab-jersey">
        <div class="panel-title">Basketball Jersey</div>
        <div class="panel-subtitle">Sando &amp; Shorts — measurements in inches</div>
        <div class="size-table-wrap">
            <table>
                <thead>
                    <tr class="group-head"><th rowspan="2">Size</th><th colspan="2">Sando</th><th colspan="3">Shorts</th></tr>
                    <tr class="group-head"><th>Chest</th><th>Height</th><th>Waist</th><th>Height</th><th>Inseam</th></tr>
                </thead>
                <tbody>
                    <tr><td>S</td><td>18.5</td><td>26</td><td>26</td><td>16</td><td>6.5</td></tr>
                    <tr><td>M</td><td>20</td><td>27.5</td><td>28</td><td>17</td><td>7</td></tr>
                    <tr><td>L</td><td>21.5</td><td>29</td><td>30</td><td>18</td><td>7.5</td></tr>
                    <tr><td>XL</td><td>22</td><td>29.5</td><td>32</td><td>19</td><td>8</td></tr>
                    <tr><td>2XL</td><td>23</td><td>31</td><td>34</td><td>20</td><td>8.5</td></tr>
                    <tr><td>3XL</td><td>24</td><td>31.5</td><td>36</td><td>21</td><td>9</td></tr>
                    <tr><td>4XL</td><td>25</td><td>32</td><td>38</td><td>22</td><td>9.5</td></tr>
                    <tr><td>5XL</td><td>26</td><td>32.5</td><td>40</td><td>23</td><td>10</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-panel" id="tab-cotton">
        <div class="panel-title">Cotton Tees</div>
        <div class="panel-subtitle">Regular fit — measurements in inches</div>
        <div class="size-table-wrap">
            <table>
                <thead><tr><th>Size</th><th>Width</th><th>Length</th></tr></thead>
                <tbody>
                    <tr><td>XS</td><td>18</td><td>25.5</td></tr>
                    <tr><td>S</td><td>19</td><td>26.5</td></tr>
                    <tr><td>M</td><td>20</td><td>27.5</td></tr>
                    <tr><td>L</td><td>21.5</td><td>28.5</td></tr>
                    <tr><td>XL</td><td>22</td><td>29</td></tr>
                    <tr><td>2XL</td><td>23</td><td>29.5</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-panel" id="tab-oversized">
        <div class="panel-title">Oversized Cotton Tees</div>
        <div class="panel-subtitle">Oversized / boxy fit — measurements in inches</div>
        <div class="size-table-wrap">
            <table>
                <thead><tr><th>Size</th><th>Width</th><th>Length</th><th>Sleeve</th></tr></thead>
                <tbody>
                    <tr><td>XS</td><td>22</td><td>27</td><td>9</td></tr>
                    <tr><td>S</td><td>23</td><td>28</td><td>10</td></tr>
                    <tr><td>M</td><td>24</td><td>29</td><td>10.5</td></tr>
                    <tr><td>L</td><td>25</td><td>30</td><td>11</td></tr>
                    <tr><td>XL</td><td>26</td><td>31</td><td>11.5</td></tr>
                    <tr><td>2XL</td><td>27</td><td>32</td><td>12</td></tr>
                    <tr><td>3XL</td><td>28</td><td>33</td><td>12.5</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-panel" id="tab-hoodie">
        <div class="panel-title">Hoodie</div>
        <div class="panel-subtitle">Measurements in inches</div>
        <div class="size-table-wrap">
            <table>
                <thead><tr><th>Size</th><th>Chest</th><th>Length</th><th>Sleeve</th></tr></thead>
                <tbody>
                    <tr><td>XS</td><td>18</td><td>24</td><td>21</td></tr>
                    <tr><td>Small</td><td>19</td><td>25</td><td>22</td></tr>
                    <tr><td>Medium</td><td>20</td><td>26.5</td><td>23</td></tr>
                    <tr><td>Large</td><td>21.5</td><td>27.5</td><td>24</td></tr>
                    <tr><td>Extra Large</td><td>22</td><td>28</td><td>25</td></tr>
                    <tr><td>2XL</td><td>23</td><td>29</td><td>26</td></tr>
                    <tr><td>3XL</td><td>24</td><td>30</td><td>27</td></tr>
                    <tr><td>4XL</td><td>24.5</td><td>30</td><td>27</td></tr>
                    <tr><td>5XL</td><td>25</td><td>30</td><td>27</td></tr>
                    <tr><td>6XL</td><td>26</td><td>30</td><td>27</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="note">
        <strong>How to measure:</strong> All measurements are in inches and taken with the garment laid flat. If you're between sizes, we recommend sizing up. For custom orders, provide your exact body measurements and our team will recommend the best fit. Questions? <a href="{{ url('/faqs') }}">Check our FAQs</a> or <a href="mailto:sales@imprintcustoms.ph">email us</a>.
    </div>

</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('tab-' + btn.dataset.tab).classList.add('active');
    });
});
</script>
@endpush
