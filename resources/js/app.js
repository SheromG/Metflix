const MESSAGE_TIME = 6500;

const intro = document.querySelector('.intro');

intro?.addEventListener('animationend', ({ target }) =>
{
  if (target === intro)
  {
    intro.remove();
  }
});
intro?.querySelector('button').addEventListener('click', () => intro.remove());

document.querySelectorAll('.message').forEach((message) => setTimeout(() => message.remove(), MESSAGE_TIME));

document.querySelectorAll('[data-scroll]').forEach((button) => button.addEventListener('click', () =>
{
  const row = button.closest('section').querySelector('.row');

  row.scrollBy({ left: Number(button.dataset.scroll) * row.clientWidth * 0.7, behavior: 'smooth' });
}));

const booking = document.querySelector('[data-booking]');

if (booking)
{
  const seats = [...booking.querySelectorAll('[name="seats[]"]')];
  const taken = new Set(seats.filter(({ disabled }) => disabled));
  const summary = booking.querySelector('output');
  const submit = booking.querySelector('[type="submit"]');
  const { price, max } = booking.dataset;

  const update = () =>
  {
    const picked = seats.filter(({ checked }) => checked);
    const isFull = picked.length >= Number(max);

    seats.forEach((seat) =>
    {
      seat.disabled = taken.has(seat) || (isFull && !seat.checked);
    });
    summary.textContent = picked.length
      ? `${picked.map(({ value }) => value).join(', ')}: ₱${(picked.length * Number(price)).toLocaleString('en-PH')}`
      : 'No seats picked yet';

    if (submit)
    {
      submit.disabled = picked.length === 0;
    }
  };

  booking.addEventListener('change', update);
  update();
}
