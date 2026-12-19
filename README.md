انا عملت Gateway تستقبل الطلب من العميل وبعد كدا تعرف الطلب رايح على انهي service من اول جزء في الرابط

يعني لو الطلب رايح على users بيوصله لسيرفر users ولو رايح على orders بيوصله لسيرفر orders

الـ URL بتاع كل سيرفر موجود في config والخدمات الجديدة اقدر اضيفها من هناك بدل ما اكتب عنوانها جوه الـ GatewayHandler

الطلب بيدخل من Route واحدة وهي api وبعدها بيروح للـ GatewayController ومنه للـ GatewayHandler

الـ GatewayHandler بيكلم ServiceClientResolver وهو اللي يختار الـ client المناسب حسب اعدادات الخدمة

خدمة users بتستخدم HttpServiceClient وخدمة orders بتستخدم CachingOrdersProxy اللي جواه HttpOrdersClient

الـ Decorator بيتضاف حوالين الـ Gateway علشان يضيف شغل زي التحقق من المفتاح او التسجيل او تحديد عدد الطلبات

الانواع اللي موجودة حاليا هي auth و log و rate_limit وبحددهم في type مع الطلب

لو بعت اكتر من type بيتكونوا كسلسلة وكل واحد يكمل للـ Decorator اللي بعده لحد ما الطلب يوصل للخدمة

الـ Proxy بيقدم نفس طريقة التعامل مع عميل orders بس بيضيف كاش للردود  لمدة 30 ثانية

الكاش المستخدم حاليا file cache ومفتاحه بيتكون من عنوان الخدمة والمسار والـ query


الـ Decorator بيضيف سلوك حوالين معالجة الطلب اما الـ Proxy بيقف مكان العميل الحقيقي ويمرر الطلب مع إضافة الكاش

مسار الطلب ببساطة

العميل → Gateway → Decorators → GatewayHandler → ServiceClientResolver → الخدمة المطلوبة

/////------------------------------///////////////////////////////////--------------///////////////////////

Q1: Where should rate limiting live: gateway, service, or both? Why?
Q2: Token Bucket vs Sliding Window: which one allows bursts and when is that acceptable?
Q3: Decorator vs Proxy vs Middleware: are they the same idea?
Q4: What is the right ratio between unit and integration tests in a real project?



A-1
في الـ Gateway علشان نوقف الطلبات الزيادة بدري قبل ما توصل لل Services ونحميها من الحمل
وفي الـ Service كمان لو محتاجين حماية لل Service نفسها او قواعد مختلفه حسب المستخدم
يعني الاتنين ينفعوا بس كل واحد له هدف مختلف
الـ Gateway يحمي النظام ككل وال Service تحمي نفسها لو حد وصلها من طريق تاني


A-2

ال Token Bucket بيسمح بزياده مؤقته في الطلبات على قد عدد الـ Tokens المتخزنه وبعدها بيرجع يزود Tokens مع الوقت
دا مناسب لو عندنا استخدام طبيعي فيه دفعات طلبات سريعه بس مش طول الوقت

الـ Sliding Window بيحسب الطلبات خلال فتره متحركه وبيخلي الحد اقرب لعدد ثابت خلال الفتره
ينفع لما عاوزين التحكم يبقى انعم ومفيش قفزه كبيره في اول او اخر الدقيقه
في ال Gateway بتاعنا Token Bucket مناسب علشان يسمح بدفعات صغيره وبعدها يحدد المعدل


A-3

كلهم ممكن يضيفوا تحكم او شغل حوالين الطلب بس مش نفس التصميم

ال Decorator بيلف Handler ويضيف شغل زي Auth او Logging او Rate Limiting من غير ما يغير ال Gateway الاساسي

الـ Proxy بيقف مكان Client حقيقي وبيتحكم في الوصول ليه زي CachingOrdersProxy اللي بيمرر الطلب لعميل orders وبيحفظ الرد

ال Middleware بيكون جزء من طريقه استقبال الطلبات في Request وبيمرر الطلب للخطوه اللي بعدها
فـ Middleware قريب في فكرته من Decorator بس مش نفس الـ Pattern بالظبط




