<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    // مصفوفة المنتجات: رقم المنتج هو مفتاح المصفوفة
    private function products(): array
    {
        return [
            1 => [
                'id' => 1,
                'name' => 'هاتف ذكي',
                'category' => 'الهواتف الذكية',
                'price' => 350,
                'description' => 'هاتف بشاشة كبيرة وواضحة وكاميرا مناسبة للتصوير اليومي، وبطارية تكفي ليوم كامل من الاستخدام.',
                'image' => 'phone.jpg',
            ],
            2 => [
                'id' => 2,
                'name' => 'لابتوب محمول',
                'category' => 'أجهزة اللابتوب',
                'price' => 720,
                'description' => 'لابتوب خفيف وعملي للدراسة والعمل والبرمجة، بشاشة مريحة للعين ولوحة مفاتيح سهلة الاستخدام.',
                'image' => 'laptop.jpg',
            ],
            3 => [
                'id' => 3,
                'name' => 'سماعات لاسلكية',
                'category' => 'السماعات',
                'price' => 45,
                'description' => 'سماعات رأس لاسلكية بصوت نقي ووسائد ناعمة، مناسبة للمحاضرات والموسيقى والمكالمات.',
                'image' => 'headphones.jpg',
            ],
            4 => [
                'id' => 4,
                'name' => 'ساعة ذكية',
                'category' => 'الساعات الذكية',
                'price' => 95,
                'description' => 'ساعة ذكية تعرض الوقت والإشعارات وتحسب خطواتك اليومية، بتصميم أنيق وسوار مريح.',
                'image' => 'watch.jpg',
            ],
            5 => [
                'id' => 5,
                'name' => 'لوحة مفاتيح',
                'category' => 'لوحات المفاتيح والإكسسوارات',
                'price' => 39,
                'description' => 'لوحة مفاتيح بأزرار سريعة الاستجابة وحجم مناسب للمكتب، مريحة في الكتابة والألعاب.',
                'image' => 'keyboard.jpg',
            ],
        ];
    }

    // عرض كل المنتجات
    public function index()
    {
        return view('products.index', ['products' => $this->products()]);
    }

    // عرض منتج واحد حسب رقمه، أو خطأ 404 إذا لم يكن موجوداً
    public function show(string $id)
    {
        $products = $this->products();

        if (! isset($products[$id])) {
            abort(404);
        }

        return view('products.show', ['product' => $products[$id]]);
    }

    // لوحة الإدارة: عدد المنتجات محسوب من المصفوفة نفسها
    public function dashboard()
    {
        return view('pages.admin-dashboard', ['productsCount' => count($this->products())]);
    }

    // الدوال التالية أنشأها خيار --resource، وهي غير مستخدمة لأن الرابط محدد بـ only

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
