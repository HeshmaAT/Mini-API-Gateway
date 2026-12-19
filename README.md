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
