const questions = [
    'Var01. You aim to exceed the expectations of attendees with every event you plan       ',
    'Var02. You are willing to spend more for a technology, audiovisual or production services provider that consistently delivers well executed events     ',
    'Var03. You have a specific approach to planning and executing events that you prefer to follow     ',
    'Var04. You generally have a very clear vision of the experience you want to deliver with each event        ',
    'Var05. You like trying new event formats, venues and settings to keep attendees engaged        ',
    'Var06. The events you plan usually require the expertise of a production company to execute        ',
    'Var07. You strive to plan and deliver events that deliver an engaging and memorable experience     ',
    'Var08. You take pride in delivering seamless meetings and events that emphasize substance over sizzle      ',
    'Var09. You take pride in planning events that are environmentally friendly and sustainable     ',
    'Var10. When possible, you like to utilize the latest mobile apps and technology to engage attendees at your events     ',
    // Add more questions as needed
];

const form = document.getElementById('calculatorForm');
let questionIndex = 0;

for (const questionText of questions) {
    const questionDiv = document.createElement('div');
    questionDiv.classList.add('question');

    const questionParagraph = document.createElement('p');
    questionParagraph.innerText = questionText;
    questionDiv.appendChild(questionParagraph);

    const radioButtonsDiv = document.createElement('div');
    radioButtonsDiv.classList.add('radio-buttons');

    for (let i = 1; i <= 7; i++) {
        const radioButton = document.createElement('input');
        radioButton.type = 'radio';
        radioButton.name = questionText; // Update this line
        radioButton.value = i;

        const radioButtonLabel = document.createElement('label');
        radioButtonLabel.innerText = i;

        radioButtonsDiv.appendChild(radioButton);
        radioButtonsDiv.appendChild(radioButtonLabel);
    }

    questionDiv.appendChild(radioButtonsDiv);
    form.appendChild(questionDiv);
    questionIndex++;
}


function validateForm() {
    const errorMessages = document.getElementsByClassName('error-message');
    while (errorMessages[0]) {
        errorMessages[0].parentNode.removeChild(errorMessages[0]);
    }

    let formIsValid = true;

    for (let i = 0; i < questions.length; i++) {
        const questionText = questions[i];
        const radioButtons = document.getElementsByName(questionText); // Update this line
        const isChecked = Array.from(radioButtons).some(radio => radio.checked);

        if (!isChecked && radioButtons.length > 0) {
            formIsValid = false;
            const errorMessage = document.createElement('span');
            errorMessage.classList.add('error-message');
            errorMessage.style.color = 'red';
            errorMessage.innerText = 'Please provide a response for this statement and click Submit again.';
            radioButtons[0].parentElement.parentElement.appendChild(errorMessage); // Update this line
        }
    }

    return formIsValid;
}



const fishersTable = [
    [10.3313591812619,13.0296218624674,13.5373502270268,13.6686167094882],
    [2.4375387743933,3.3510065965813,3.6355329833372,2.5321859280090],
    [5.3048563342929,5.4586749571146,6.6719855870479,6.4440222435160],
    [8.2070635682613,8.9434391956015,10.2905880970662,9.8648055216962],
    [2.7477625070363,3.5389192600589,4.0776065997711,2.6321567815172],
    [1.5688126821462,2.1612328265737,2.4789131232399,1.5040809426995],
    [10.1270449883078,12.8467517799165,13.7442558785814,13.0651879820241],
    [7.0916151631718,7.1931976223746,8.3825088550801,7.7798692884425],
    [2.9530220863764,3.5540084814352,4.1839648891043,3.4198783596726],
    [2.1236036278427,2.9153662805511,3.3136741118971,2.3586429711452],
];

document.getElementById('calculateBtn').addEventListener('click', function () {
    // Call the validateForm function here
    if (!validateForm()) {
        return;
    }



// Remove any existing result text paragraph
    const existingResultText = document.getElementById('resultText');
    if (existingResultText) {
        existingResultText.remove();
    }



    let selectedValues = [];
    for (const questionText of questions) {
        const radioButtonName = questionText;
        const questionValue = form[radioButtonName].value;
        selectedValues.push(parseInt(questionValue));
    }

    const showTable = 'No'; //only show results table if set to Yes

    if (showTable === 'Yes') {

    resultsTable.innerHTML = `
        <tr>
            <th>Questions</th>
            <th>Value of Response</th>
            <th>Segment 1</th>
            <th>Segment 2</th>
            <th>Segment 3</th>
            <th>Segment 4</th>
        </tr>
    `;
}

    let segmentSums = [0, 0, 0, 0];

    for (let i = 0; i < questions.length; i++) {
        const question = questions[i];
        const valueOfResponse = selectedValues[i];
        const rowData = fishersTable[i];

        const segmentValues = [
            parseFloat((rowData[0] * valueOfResponse).toFixed(12)),
            parseFloat((rowData[1] * valueOfResponse).toFixed(12)),
            parseFloat((rowData[2] * valueOfResponse).toFixed(12)),
            parseFloat((rowData[3] * valueOfResponse).toFixed(12)),
        ];

        segmentSums = segmentSums.map((sum, index) => sum + segmentValues[index]);

          if (showTable === 'Yes') {

        resultsTable.innerHTML += `
            <tr>
                <td>${question}</td>
                <td>${valueOfResponse}</td>
                <td>${segmentValues[0]}</td>
                <td>${segmentValues[1]}</td>
                <td>${segmentValues[2]}</td>
                <td>${segmentValues[3]}</td>
            </tr>
        `;
        }
    }

    const constants = [-135.2175476753210,-189.8713265752460,-235.0060799521050,-196.6133412544060];
    segmentSums = segmentSums.map((sum, index) => sum + constants[index]);

    

if (showTable === 'Yes') {

    resultsTable.innerHTML += `
        <tr>
            <td>Constant</td>
            <td></td>
            <td>${constants[0]}</td>
            <td>${constants[1]}</td>
            <td>${constants[2]}</td>
            <td>${constants[3]}</td>
        </tr>
        <tr>
            <td>Sum</td>
            <td></td>
            <td>${segmentSums[0].toFixed(5)}</td>
            <td>${segmentSums[1].toFixed(5)}</td>
            <td>${segmentSums[2].toFixed(5)}</td>
            <td>${segmentSums[3].toFixed(5)}</td>
        </tr>
    `;
}

    const maxIndex = segmentSums.indexOf(Math.max(...segmentSums));
    const columnHeader = `Segment ${maxIndex + 1}`;

    const resultDiv = document.getElementById('result');
    const resultText = document.createElement('p');
    resultText.id = 'resultText'; // Add an ID to the result text paragraph
    resultText.innerText = `This individual belongs in ${columnHeader}.`;
    resultDiv.appendChild(resultText);



});
