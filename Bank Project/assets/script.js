document.addEventListener('DOMContentLoaded', function(){
  const form = document.getElementById('transferForm');
  if(!form) return;
  form.addEventListener('submit', function(e){
    const amt = parseFloat(form.amount.value);
    if(isNaN(amt) || amt <= 0) {
      e.preventDefault();
      alert('Enter a valid amount');
    }
    if(form.from_id.value === form.to_id.value) {
      e.preventDefault();
      alert('From and To cannot be same.');
    }
  });
});
