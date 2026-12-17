@extends('public.layouts.header_black')
@section('title', 'Assurance')

@section('content')
    <section class="assuranceSection p-5">

    </section>
    <style>
        .paraFont ul li {
            line-height: 2rem !important;
        }
    </style>

    <section class="m-3 mx-md-5 my-md-5">
        <div class="container py-4">
            <!-- <div class="breadcrumb">
                <a href="/" title="Home" class="a_link">
                    Home
                </a> &nbsp; ♦ &nbsp;
                <span>assurance</span>
            </div> -->
            @php $isAr = app()->getLocale() === 'ar'; @endphp
            <h2 class="pb-4 text-center title text-black {{ $isAr ? '' : 'text-uppercase' }} border-bottom border-black">{{ $isAr ? 'الضمان' : 'assurance' }}</h2>

            @if($isAr)
            <div class="subTitle my-3">الإمارات</div>
            <div class="paraFont">
                <ul>
                    <li>استبدال أو إعادة شراء مجوهرات الألماس بنسبة ٨٠٪ في أي وقت من تاريخ الشراء.</li>
                    <li>تُخصم تكلفة تصنيع الأحجار والكوندان، إن وُجد، من قيمة الفاتورة.</li>
                    <li>يُحسب الذهب والبلاتين والفضة والبلاديوم بسعر الشراء الحالي.</li>
                    <li>استبدال مجوهرات الألماس يكون مقابل شراء مجوهرات ألماس فقط.</li>
                    <li>السوليتير يُستبدل أو يُرجَع حسب سعر السوق الحالي.</li>
                    <li>استبدال الذهب يكون بذهب فقط. يُحسب الوزن الصافي بسعر الشراء الحالي بعد خصم أي إضافات أو أحجار.</li>
                    <li>التحقق والتقييم قد يأخذ إلى ٣ أيام عمل. لازم الفاتورة الأصلية والشهادة وقت الاستبدال.</li>
                    <li>القطعة لازم تكون بحالتها الأصلية. أي تعديل أو تلف في المجوهرات أو الألماس أو الأحجار ما يدخل في الاستبدال أو إعادة الشراء.</li>
                    <li>للدار الحق، بعد التقييم، ترفض شراء أي قطعة.</li>
                    <li>القطع المفصّلة حسب الطلب، والألماس والأحجار اللي انطلبت للعميل، ما تدخل في الاستبدال أو الإرجاع. وللدار الحق ترفض شراءها بعد التقييم.</li>
                    <li>إرشادات الاستبدال وإعادة الشراء ما تشمل الساعات ومجوهرات اللؤلؤ.</li>
                    <li>استلام الطلب أو المطالبة بالعربون لازم يكون خلال ٩٠ يوم من تاريخ الطلب والعربون. بعد ٩٠ يوم ما تتحمل الدار أي مطالبة.</li>
                    <li>الطلب بعد ما يتأكد ما ينلغى ولا يُسترجع ولا يُستبدل، إلا إذا القانون يلزم. إذا وصلت القطعة فيها عيب أو تلف أو غير مطابقة لعقد البيع، قد يحق للعميل استرجاع أو استبدال أو تصليح أو علاج آخر حسب قوانين حماية المستهلك.</li>
                    <li>أي رسوم تحمّلتها حنيف على المعاملة، ومنها رسوم البطاقة، تُخصم عند إعادة الشراء. القيمة تكون صافية من ضريبة القيمة المضافة والضرائب اللي اندفعت قبل. إذا العميل استرجع ضريبة السائح عند مغادرة الإمارات، تُحسب القيمة الصافية فقط.</li>
                </ul>
            </div>
            <div class="my-4 border-bottom border-black"></div>
            <div class="subTitle my-3">كل المجموعات المعروضة في الموقع حسب التوفّر.</div>
            @else
            <div class="subTitle my-3">
                PAKISTAN
            </div>
            <div class="paraFont">
                <ul>
                    <li>Diamonds sold in Jewellery articles can be exchanged at 100% Value after one year and 80% cash back on Diamonds any time.</li>
                    <li>Diamond Jewellery will be exchanged against purchase of Diamond Jewellery only.</li>
                    <li>Diamond Polki Jewellery will be exchanged at 70% value of the Jewellery article against Diamond Polki Jewellery only.</li>
                    <li>Solitaires will be returned or exchanged as per current market value.</li>
                    <li>Purchase of gold, platinum and palladium will be at Net Weight and will be calculated at the present buying rate after deducting any value addition charges/stones etc.</li>
                    <li>Jewellery for exchange or buyback must be in original condition. Any altered, damaged jewellery, diamonds, gemstones will not be considered for exchange or buyback.</li>
                    <li>Customized Jewellery, Diamonds, and Stones procured on customer order, will not be considered for exchange/return. Company Reserves the right to reject purchase of such Jewellery after evaluation.</li>
                    <li>Verification and Valuation of Jewellery for exchange/buyback may take up to 3 working days.</li>
                    <li>Original invoice &amp; certificate must be presented at the time of exchange or return.</li>
                    <li>Delivery of order or advance claim must be made within 90 days of the order and advance date, after 90 days company will not be held liable in any case for any claim.</li>
                    <li>Orders once placed cannot be cancelled, refunded or exchanged, except where required by applicable law. If a product is received defective, damaged, or does not conform to the contract of sale, customers may be entitled to a refund, replacement, repair, or other remedy in accordance with applicable consumer protection laws</li>
                    <li>All Govt Taxes will be applicable on the confirmation of the purchase.</li>
                    <li>Any charges incurred by Hanif Jewellery on the Transactions including credit card charges will be deducted in case of buyback. The value for exchange/buyback will be net of VAT/Taxes amount paid earlier. In case the customer has opted for Tourist VAT/Taxes Refund at the time of exiting Pakistan, only the net value will be considered for exchange/buyback.</li>
                    <li>It is the company’s sole discretion to reject or purchase any product after evaluation.</li>
                    <li>Online Orders will be dispatched upon receiving of complete funds during business days only.</li>
                    <li>The confirmation of payment and delivery of the product is not facilitated on Saturdays, Sundays, and public holidays.</li>
                    <li>Company reserves the rights to update the guidelines without any prior notice.</li>
                </ul>
            </div>
            <div class="my-4 border-bottom border-black"></div>

            <div class="subTitle my-3">
                UNITED ARAB EMIRATES
            </div>
            <div class="paraFont">
                <ul>
                    <li>80% Exchange/Buyback on Diamond Jewellery anytime from the date of purchase.</li>
                    <li>The cost of manufacturing Stones, Kundan (if any) used in Jewellery article will be deducted from the value of invoice.</li>
                    <li>The cost of gold, platinum, silver, palladium will be calculated at the current buying rate.</li>
                    <li>Diamond Jewellery will be exchanged against purchase of Diamond Jewellery only.</li>
                    <li>Solitaires will be exchanged/returned at the current market value.</li>
                    <li>Exchange of Gold will be allowed for Gold only. Net weight of gold will be calculated at the current buying rate after deducting any value addition charges/stones etc.</li>
                    <li>Verification and Valuation of Jewellery for exchange/buyback may take up to 3 working days. Original invoice &amp; certificate must be presented at the time of exchange.</li>
                    <li>Jewellery for exchange or buyback must be in original condition. Any altered, damaged jewellery, diamonds, gemstones will not be considered for exchange or buyback.</li>
                    <li>It is company’s sole discretion to reject or purchase any product after evaluation.</li>
                    <li>Customized Jewellery, Diamonds, Stones procured on customer order, will not be considered for exchange/return. Company reserves the right to reject purchase of such Jewellery after evaluation.</li>
                    <li>The company’s Exchange/Buyback guidelines do not apply on the purchase of watches &amp; Pearl Jewellery.</li>
                    <li>Delivery of order or advance claim must be made within 90 days of the order date and advance. After 90 days company will not be held liable in any case for any claim.</li>
                    <li>Orders once placed cannot be cancelled, refunded or exchanged, except where required by applicable law. If a product is received defective, damaged, or does not conform to the contract of sale, customers may be entitled to a refund, replacement, repair, or other remedy in accordance with applicable consumer protection laws</li>
                    <li>Any charges incurred by Hanif Jewellery on the Transactions including credit card charges will be deducted in case of buyback. The value for exchange/buyback will be net of VAT/Taxes amount paid earlier. In case the customer has opted for Tourist VAT Refund at the time of exiting UAE, only the net value will be considered for exchange/buyback.</li>
                </ul>
            </div>
            <div class="my-4 border-bottom border-black"></div>

            <div class="subTitle my-3">
                All collections displayed on the website is subject to availability.
            </div>
            @endif
        </div>
    </section>
@endsection
