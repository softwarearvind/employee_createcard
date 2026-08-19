<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>AI Voice Call</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        .container {
            width: 500px;
            max-width: 90%;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,.1);
            text-align: center;
        }

        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #111827;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            font-size: 40px;
        }

        h1 {
            margin-bottom: 10px;
        }

        #status {
            margin: 20px 0;
            color: #555;
        }

        button {
            border: none;
            padding: 15px 25px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 16px;
            margin: 5px;
        }

        #startCall {
            background: #16a34a;
            color: white;
        }

        #stopCall {
            background: #dc2626;
            color: white;
        }

        #stopCall:disabled,
        #startCall:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        #conversation {
            margin-top: 25px;
            text-align: left;
            max-height: 300px;
            overflow-y: auto;
        }

        .user {
            background: #dbeafe;
            padding: 10px;
            margin: 8px 0;
            border-radius: 10px;
        }

        .ai {
            background: #dcfce7;
            padding: 10px;
            margin: 8px 0;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="avatar">
        🤖
    </div>

    <h1>AI Voice Assistant</h1>

    <p id="status">
        Ready to call
    </p>

    <button id="startCall">
        📞 Start Call
    </button>

    <button id="stopCall" disabled>
        ❌ End Call
    </button>

    <div id="conversation"></div>

</div>

<script>

const startCall = document.getElementById('startCall');
const stopCall = document.getElementById('stopCall');
const statusText = document.getElementById('status');
const conversation = document.getElementById('conversation');

let recognition;
let calling = false;

const SpeechRecognition =
    window.SpeechRecognition ||
    window.webkitSpeechRecognition;

if (!SpeechRecognition) {

    statusText.innerText =
        "Speech recognition is not supported. Please use Chrome.";

} else {

    recognition = new SpeechRecognition();

    recognition.lang = 'en-IN';

    recognition.continuous = false;

    recognition.interimResults = false;

    recognition.onresult = async function(event) {

        const message =
            event.results[0][0].transcript;

        addMessage('You', message, 'user');

        await sendToAI(message);

    };

    recognition.onerror = function(event) {

        console.log(event.error);

        if (calling) {

            statusText.innerText =
                "Could not understand. Please speak again.";

        }
    };

    recognition.onend = function() {

        if (calling) {

            statusText.innerText =
                "Listening...";

            setTimeout(() => {

                if (calling) {

                    recognition.start();

                }

            }, 500);
        }
    };
}

startCall.addEventListener('click', function() {

    calling = true;

    startCall.disabled = true;

    stopCall.disabled = false;

    statusText.innerText =
        "Listening... Speak now.";

    recognition.start();

});

stopCall.addEventListener('click', function() {

    calling = false;

    startCall.disabled = false;

    stopCall.disabled = true;

    statusText.innerText =
        "Call ended.";

    if (recognition) {

        recognition.stop();

    }

    speechSynthesis.cancel();

});

async function sendToAI(message)
{
    statusText.innerText =
        "AI is thinking...";

    try {

        const response = await fetch(
            "{{ route('ai.chat') }}",
            {
                method: "POST",

                headers: {
                    "Content-Type": "application/json",

                    "X-CSRF-TOKEN":
                        document
                            .querySelector(
                                'meta[name="csrf-token"]'
                            )
                            .getAttribute('content')
                },

                body: JSON.stringify({
                    message: message
                })
            }
        );

        const data = await response.json();

        if (!data.success) {

            throw new Error(
                data.message || 'AI error'
            );
        }

        addMessage(
            'AI',
            data.answer,
            'ai'
        );

        speak(data.answer);

    } catch (error) {

        console.error(error);

        statusText.innerText =
            "AI response error.";

    }
}

function speak(text)
{
    speechSynthesis.cancel();

    const speech =
        new SpeechSynthesisUtterance(text);

    speech.lang = 'en-IN';

    speech.rate = 1;

    speech.pitch = 1;

    speech.onstart = function() {

        statusText.innerText =
            "AI is speaking...";

    };

    speech.onend = function() {

        if (calling) {

            statusText.innerText =
                "Listening...";

        }
    };

    speechSynthesis.speak(speech);
}

function addMessage(sender, message, type)
{
    const div =
        document.createElement('div');

    div.className = type;

    div.innerHTML =
        `<strong>${sender}:</strong> ${message}`;

    conversation.appendChild(div);

    conversation.scrollTop =
        conversation.scrollHeight;
}

</script>

</body>
</html>
