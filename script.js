const menuButton = document.getElementById('menuButton');
const navigation = document.getElementById('navigation');

menuButton.addEventListener('click', function () {
  navigation.classList.toggle('open');
});

navigation.querySelectorAll('a').forEach(function (link) {
  link.addEventListener('click', function () {
    navigation.classList.remove('open');
  });
});

const modal = document.getElementById('modal');
const modalClose = document.getElementById('modalClose');
const chosenPlan = document.getElementById('chosenPlan');
const planForm = document.getElementById('planForm');
const planMessage = document.getElementById('planMessage');

document.querySelectorAll('.signup').forEach(function (button) {
  button.addEventListener('click', function () {
    chosenPlan.textContent = 'Абонемент: ' + button.dataset.plan;
    modal.classList.add('show');
  });
});

modalClose.addEventListener('click', function () {
  modal.classList.remove('show');
});

modal.addEventListener('click', function (event) {
  if (event.target === modal) {
    modal.classList.remove('show');
  }
});

planForm.addEventListener('submit', function (event) {
  event.preventDefault();
  planMessage.textContent = 'Спасибо! Заявка принята (демо).';
  planForm.reset();
});

const contactForm = document.getElementById('contactForm');
const formMessage = document.getElementById('formMessage');

contactForm.addEventListener('submit', function (event) {
  event.preventDefault();
  formMessage.textContent = 'Спасибо! Мы свяжемся с вами (демо-режим).';
  contactForm.reset();
});
