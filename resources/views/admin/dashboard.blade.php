@extends('layouts.admin')

@section('content')
    <section data-admin-panel="overview">
        <h2><span class="lang-hi">डैशबोर्ड</span><span class="lang-en">Dashboard</span></h2>
        <div class="admin-stats">
            <article class="stat"><span><span class="lang-hi">कुल दान राशि</span><span class="lang-en">Total donated</span></span><strong>₹ 12,56,800</strong></article>
            <article class="stat"><span><span class="lang-hi">कुल सदस्य</span><span class="lang-en">Total members</span></span><strong>1,248</strong></article>
            <article class="stat"><span><span class="lang-hi">सक्रिय प्रोजेक्ट</span><span class="lang-en">Active projects</span></span><strong>9</strong></article>
            <article class="stat"><span><span class="lang-hi">इस माह के दान</span><span class="lang-en">Donations this month</span></span><strong>2,356</strong></article>
        </div>
        <div class="chart-row">
            <article class="panel">
                <h2><span class="lang-hi">दान का उद्देश्य</span><span class="lang-en">Purpose of donations</span></h2>
                <div class="pie" role="img" aria-label="Sample chart of donation purposes"></div>
                <ul class="legend">
                    <li><i style="background:#e03131"></i><span class="lang-hi">सामूहिक विवाह</span><span class="lang-en">Community wedding</span></li>
                    <li><i style="background:#f0b429"></i><span class="lang-hi">शिक्षा सहायता</span><span class="lang-en">Education support</span></li>
                    <li><i style="background:#178a45"></i><span class="lang-hi">अन्न सेवा</span><span class="lang-en">Food service</span></li>
                    <li><i style="background:#0b3f91"></i><span class="lang-hi">गौशाला</span><span class="lang-en">Gaushala</span></li>
                    <li><i style="background:#7c3aed"></i><span class="lang-hi">वृद्धाश्रम</span><span class="lang-en">Home for elders</span></li>
                    <li><i style="background:#0891b2"></i><span class="lang-hi">अन्य राहत</span><span class="lang-en">Other relief</span></li>
                </ul>
            </article>
            <article class="panel">
                <h2><span class="lang-hi">मासिक दान रिपोर्ट</span><span class="lang-en">Monthly donation report</span></h2>
                <div class="bars" aria-hidden="true">
                    <div><span style="height:45%"></span><span class="lang-hi">अप्रैल</span><span class="lang-en">Apr</span></div>
                    <div><span style="height:62%"></span><span class="lang-hi">मई</span><span class="lang-en">May</span></div>
                    <div><span style="height:40%"></span><span class="lang-hi">जून</span><span class="lang-en">Jun</span></div>
                    <div><span style="height:78%"></span><span class="lang-hi">जुलाई</span><span class="lang-en">Jul</span></div>
                    <div><span style="height:70%"></span><span class="lang-hi">अगस्त</span><span class="lang-en">Aug</span></div>
                    <div><span style="height:90%"></span><span class="lang-hi">सितंबर</span><span class="lang-en">Sep</span></div>
                </div>
            </article>
        </div>
    </section>

    <section data-admin-panel="members" hidden>
        <h2><span class="lang-hi">सदस्य सूची</span><span class="lang-en">Member list</span></h2>
        <div class="table-card">
            <table>
                <thead><tr><th><span class="lang-hi">नंबर</span><span class="lang-en">Number</span></th><th><span class="lang-hi">नाम</span><span class="lang-en">Name</span></th><th><span class="lang-hi">स्थिति</span><span class="lang-en">Status</span></th></tr></thead>
                <tbody>
                    <tr><td>SM30225001</td><td><span class="lang-hi">नमूना सदस्य 1</span><span class="lang-en">Sample member 1</span></td><td><span class="lang-hi">दिखावट</span><span class="lang-en">Preview</span></td></tr>
                    <tr><td>SM30225002</td><td><span class="lang-hi">नमूना सदस्य 2</span><span class="lang-en">Sample member 2</span></td><td><span class="lang-hi">दिखावट</span><span class="lang-en">Preview</span></td></tr>
                    <tr><td>SM30225003</td><td><span class="lang-hi">नमूना सदस्य 3</span><span class="lang-en">Sample member 3</span></td><td><span class="lang-hi">दिखावट</span><span class="lang-en">Preview</span></td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section data-admin-panel="donations" hidden>
        <h2><span class="lang-hi">दान रिपोर्ट</span><span class="lang-en">Donation report</span></h2>
        <div class="table-card">
            <table>
                <thead><tr><th><span class="lang-hi">रसीद</span><span class="lang-en">Receipt</span></th><th><span class="lang-hi">प्रोजेक्ट</span><span class="lang-en">Project</span></th><th><span class="lang-hi">राशि</span><span class="lang-en">Amount</span></th></tr></thead>
                <tbody>
                    <tr><td>RCP10001001</td><td><span class="lang-hi">शिक्षा सहायता</span><span class="lang-en">Education support</span></td><td>₹ 501</td></tr>
                    <tr><td>RCP10001002</td><td><span class="lang-hi">अन्न सेवा</span><span class="lang-en">Food service</span></td><td>₹ 1,100</td></tr>
                    <tr><td>RCP10001003</td><td><span class="lang-hi">सामूहिक विवाह</span><span class="lang-en">Community wedding</span></td><td>₹ 2,100</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <section data-admin-panel="projects" hidden>
        <h2><span class="lang-hi">प्रोजेक्ट</span><span class="lang-en">Projects</span></h2>
        @include('partials.projects', ['style' => 'cards'])
    </section>
@endsection
