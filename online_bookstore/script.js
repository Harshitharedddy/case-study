// scripts.js

function validateRegistration(form) {
  const name = form.name.value.trim();
  const pwd = form.password.value;
  const email = form.email.value.trim();
  const phone = form.phone.value.trim();

  if (!/^[A-Za-z ]{6,}$/.test(name)) {
    alert('Name must be at least 6 letters and alphabetic.');
    form.name.focus(); return false;
  }
  if (pwd.length < 6) {
    alert('Password must be at least 6 characters.'); form.password.focus(); return false;
  }
  if (!/^\S+@\S+\.\S+$/.test(email)) {
    alert('Enter a valid email.'); form.email.focus(); return false;
  }
  if (!/^\d{10}$/.test(phone)) {
    alert('Phone must be exactly 10 digits.'); form.phone.focus(); return false;
  }
  return true;
}

async function addToCart(bookId) {
  try {
    const res = await fetch('add_to_cart.php', {
      method: 'POST',
      headers: {'Content-Type':'application/x-www-form-urlencoded'},
      body: 'book_id=' + encodeURIComponent(bookId)
    });
    const data = await res.json();
    if (data.ok) {
      // update cart count in top menu by reloading the page header is easiest
      alert('Added to cart');
      // optionally reload to show updated count
      location.reload();
    } else {
      alert('Error: ' + (data.error || 'Cannot add'));
    }
  } catch (e) {
    alert('Network error');
  }
}

async function updateQty(itemId, qty) {
  try {
    const res = await fetch('update_cart.php', {
      method: 'POST',
      headers: {'Content-Type':'application/x-www-form-urlencoded'},
      body: 'item_id=' + encodeURIComponent(itemId) + '&qty=' + encodeURIComponent(qty)
    });
    const data = await res.json();
    if (data.ok) location.reload();
    else alert('Error');
  } catch (e) { alert('Network error'); }
}
