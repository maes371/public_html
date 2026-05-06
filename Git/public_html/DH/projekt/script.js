document.addEventListener("DOMContentLoaded", function() {
  // Element odpowiadający za wyświetlanie pozostałych punktów
  const remainingPointsInput = document.getElementById("remaining-points-input");
  let remainingPoints = parseInt(remainingPointsInput.value, 10);

  // Lista atrybutów, dla których obsługujemy przyciski zwiększania i zmniejszania
  const attributes = ["strength", "dexterity", "intelligence", "charisma"];

  // Ustawiamy początkową wartość atrybutów na 0
  attributes.forEach(attr => {
    const inputField = document.getElementById(`${attr}-value`);
    inputField.value = "0";
  });

  // Obsługa przycisków zwiększających wartość atrybutów
  const increaseButtons = document.querySelectorAll("button.increase");
  increaseButtons.forEach(button => {
    button.addEventListener("click", function() {
      const attr = this.getAttribute("data-attribute");
      const inputField = document.getElementById(`${attr}-value`);
      let currentValue = parseInt(inputField.value, 10);
      if (remainingPoints > 0) {
        currentValue++;
        remainingPoints--;
        inputField.value = currentValue;
        remainingPointsInput.value = remainingPoints;
      }
    });
  });

  // Obsługa przycisków zmniejszających wartość atrybutów
  const decreaseButtons = document.querySelectorAll("button.decrease");
  decreaseButtons.forEach(button => {
    button.addEventListener("click", function() {
      const attr = this.getAttribute("data-attribute");
      const inputField = document.getElementById(`${attr}-value`);
      let currentValue = parseInt(inputField.value, 10);
      if (currentValue > 0) {
        currentValue--;
        remainingPoints++;
        inputField.value = currentValue;
        remainingPointsInput.value = remainingPoints;
      }
    });
  });

  // Obsługa przycisku generowania postaci
  document.getElementById("generate-character").addEventListener("click", function() {
    const race = document.getElementById("race").value;
    const clazz = document.getElementById("class").value;
    const strength = document.getElementById("strength-value").value;
    const dexterity = document.getElementById("dexterity-value").value;
    const intelligence = document.getElementById("intelligence-value").value;
    const charisma = document.getElementById("charisma-value").value;

    const resultParagraph = document.getElementById("character-result");
    resultParagraph.innerHTML = `<strong>Twoja postać:</strong><br>
      Rasa: ${race}<br>
      Klasa: ${clazz}<br>
      Siła: ${strength}<br>
      Zręczność: ${dexterity}<br>
      Inteligencja: ${intelligence}<br>
      Charyzma: ${charisma}`;
  });
});
