// تحسين الأداء: lazy loading للصور (إذا لم يدعم المتصفح)
document.addEventListener('DOMContentLoaded', function() {
  const images = document.querySelectorAll('img[loading="lazy"]');
  images.forEach(img => {
    img.classList.add('lazy-load');
    img.addEventListener('load', () => img.classList.add('loaded'));
  });
});

// تبديل اللغة (اختياري)
document.getElementById('lang-toggle').addEventListener('click', function(e) {
  e.preventDefault();
  document.body.classList.toggle('en');
  this.textContent = document.body.classList.contains('en') ? 'عربي' : 'English';
  // يمكن إضافة logic لترجمة النصوص عبر API إذا أردت
});

// فلاتر المعرض
const filterBtns = document.querySelectorAll('.filter-btn');
const galleryItems = document.querySelectorAll('.gallery-items .item');

filterBtns.forEach(btn => {
  btn.addEventListener('click', function() {
    filterBtns.forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    const filter = this.dataset.filter;
    galleryItems.forEach(item => {
      if (filter === 'all' || item.dataset.category === filter) {
        item.style.display = 'block';
      } else {
        item.style.display = 'none';
      }
    });
  });
});

// بحث في المدونة
const searchInput = document.getElementById('blog-search');
const categoryFilter = document.getElementById('category-filter');
const posts = document.querySelectorAll('.posts-list .post-item');

function filterPosts() {
  const searchTerm = searchInput.value.toLowerCase();
  const category = categoryFilter.value;
  posts.forEach(post => {
    const title = post.querySelector('.card-title').textContent.toLowerCase();
    const postCategory = post.dataset.category;
    if ((title.includes(searchTerm) || searchTerm === '') && (category === 'all' || postCategory === category)) {
      post.style.display = 'block';
    } else {
      post.style.display = 'none';
    }
  });
}

searchInput.addEventListener('input', filterPosts);
categoryFilter.addEventListener('change', filterPosts);

// تحقق نموذج (validation بسيط)
const forms = document.querySelectorAll('form');
forms.forEach(form => {
  form.addEventListener('submit', function(e) {
    // مثال: تحقق إذا كان البريد صالحاً
    const email = form.querySelector('input[type="email"]');
    if (email && !email.value.includes('@')) {
      e.preventDefault();
      alert('الرجاء إدخال بريد إلكتروني صالح.');
    }
  });
});