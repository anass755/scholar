<?php

namespace App\Services;

class SmartAI
{
    private $question;
    private $questionLower;

    public function __construct($question)
    {
        $this->question = $question;
        $this->questionLower = strtolower($question);
    }

    public function getResponse()
    {
        // Try each response category
        $response = $this->checkConversational() ??
                    $this->checkMath() ??
                    $this->checkQuestions() ??
                    $this->checkEducation() ??
                    $this->checkScience() ??
                    $this->checkTechnology() ??
                    $this->checkGeneralKnowledge() ??
                    $this->checkAdvice() ??
                    $this->checkEntertainment() ??
                    $this->getGenericResponse();

        return $response;
    }

    private function checkConversational()
    {
        $patterns = [
            '/\b(hi|hello|hey|howdy|greetings|yo|sup|wassup)\b/' => "Hello! 👋 Welcome to Scholar School Management System. I'm your AI assistant. How can I help you today?",
            
            '/\b(how are you|how r u|how are u|how do you do|what\'s up|how is it going|how\'s life|how have you been)\b/' => "I'm doing fantastic! Thanks for asking! 🎉 I'm here and ready to help with anything you need - school data, general questions, or just a chat. What can I do for you?",
            
            '/\b(good morning|morning|gm)\b/' => "Good morning! ☀️ Hope you're having a wonderful start to your day. How can I assist you today?",
            
            '/\b(good afternoon|afternoon|ga)\b/' => "Good afternoon! 🌤️ Hope your day is going well. What can I help you with?",
            
            '/\b(good evening|evening|ge)\b/' => "Good evening! 🌙 I hope you had a productive day. How can I assist you?",
            
            '/\b(good night|night|gn|sleep tight)\b/' => "Good night! 🌙 Sleep well and sweet dreams! Feel free to come back anytime you need help.",
            
            '/\b(bye|goodbye|see you|cya|ttyl|take care|farewell|later|peace out)\b/' => "Goodbye! 👋 It was nice chatting with you. Take care and have a wonderful day! Come back anytime you need assistance.",
            
            '/\b(thank|thanks|thank you|ty|tysm|thanks a lot|appreciate it|grateful)\b/' => "You're very welcome! 😊 I'm so glad I could help. Feel free to ask me anything else anytime!",
            
            '/\b(you\'re welcome|you are welcome|no problem|np|anytime|my pleasure|don\'t mention it)\b/' => "Thank you for being polite! 😊 How else can I assist you?",
            
            '/\b(sorry|apologize|my bad|oops|my mistake)\b/' => "No worries at all! 😊 Mistakes happen. How can I help you?",
            
            '/\b(ok|okay|k|kk|got it|roger that|understood|copy that|10-4)\b/' => "Great! 👍 Let me know if you need anything else!",
            
            '/\b(cool|awesome|amazing|great|fantastic|excellent|nice|good job|well done|brilliant|superb)\b/' => "Thank you! 😊 I'm glad you like it! Is there anything else I can help you with?",
        ];

        foreach ($patterns as $pattern => $response) {
            if (preg_match($pattern, $this->questionLower)) {
                return $response;
            }
        }

        return null;
    }

    private function checkMath()
    {
        // Addition
        if (preg_match('/(\d+)\s*(?:\+|plus|and)\s*(\d+)/', $this->question, $m)) {
            $result = $m[1] + $m[2];
            return "The answer is **{$result}** ✓\n\n{$m[1]} + {$m[2]} = {$result}";
        }

        // Subtraction
        if (preg_match('/(\d+)\s*(?:-|minus|subtract|take away)\s*(\d+)/', $this->question, $m)) {
            $result = $m[1] - $m[2];
            return "The answer is **{$result}** ✓\n\n{$m[1]} - {$m[2]} = {$result}";
        }

        // Multiplication
        if (preg_match('/(\d+)\s*(?:\*|×|x|times|multiplied by)\s*(\d+)/', $this->question, $m)) {
            $result = $m[1] * $m[2];
            return "The answer is **{$result}** ✓\n\n{$m[1]} × {$m[2]} = {$result}";
        }

        // Division
        if (preg_match('/(\d+)\s*(?:\/|÷|divided by|over)\s*(\d+)/', $this->question, $m)) {
            if ($m[2] != 0) {
                $result = round($m[1] / $m[2], 2);
                return "The answer is **{$result}** ✓\n\n{$m[1]} ÷ {$m[2]} = {$result}";
            }
        }

        // Square
        if (preg_match('/square of (\d+)|(\d+) squared/', $this->question, $m)) {
            $num = $m[1] ?: $m[2];
            $result = $num * $num;
            return "The square of {$num} is **{$result}** ✓\n\n{$num}² = {$result}";
        }

        // Square root
        if (preg_match('/square root of (\d+)|sqrt\s*(\d+)/', $this->question, $m)) {
            $num = $m[1] ?: $m[2];
            $result = round(sqrt($num), 2);
            return "The square root of {$num} is **{$result}** ✓\n\n√{$num} = {$result}";
        }

        // Percentage
        if (preg_match('/(\d+)% of (\d+)|what is (\d+) percent of (\d+)/', $this->question, $m)) {
            $percent = $m[1] ?: $m[3];
            $total = $m[2] ?: $m[4];
            $result = round(($percent / 100) * $total, 2);
            return "{$percent}% of {$total} is **{$result}** ✓";
        }

        return null;
    }

    private function checkQuestions()
    {
        // Who questions
        if (preg_match('/\bwho\b.*\b(invented|created|made|developed|founded|started|discovered|found)\b/i', $this->question, $m)) {
            $thing = preg_replace('/\bwho\b.*\b' . $m[2] . '\b/i', '', $this->question);
            $thing = trim(preg_replace('/\?$/', '', $thing));
            
            $inventions = [
                'light bulb' => 'Thomas Edison invented the practical incandescent light bulb in 1879. 💡',
                'telephone' => 'Alexander Graham Bell invented the telephone in 1876. ☎️',
                'computer' => 'Charles Babbage is considered the "father of the computer" for his work on the Analytical Engine. 💻',
                'internet' => 'The internet was developed by many researchers, but Vint Cerf and Bob Kahn created TCP/IP protocol. 🌐',
                'electricity' => 'Benjamin Franklin discovered electricity through his famous kite experiment. ⚡',
                'penicillin' => 'Alexander Fleming discovered penicillin in 1928. 💊',
                'television' => 'Philo Farnsworth invented the first fully electronic television system. 📺',
                'car' => 'Karl Benz created the first practical automobile in 1885. 🚗',
                'airplane' => 'The Wright brothers (Orville and Wilbur) invented and flew the first successful airplane in 1903. ✈️',
                'radio' => 'Guglielmo Marconi developed the first successful radio transmission system. 📻',
                'facebook' => 'Mark Zuckerberg founded Facebook in 2004 while at Harvard University. 👤',
                'google' => 'Larry Page and Sergey Brin founded Google in 1998 at Stanford. 🔍',
                'microsoft' => 'Bill Gates and Paul Allen founded Microsoft in 1975. 💻',
                'apple' => 'Steve Jobs, Steve Wozniak, and Ronald Wayne founded Apple in 1976. 🍎',
            ];
            
            foreach ($inventions as $key => $answer) {
                if (stripos($thing, $key) !== false) {
                    return $answer;
                }
            }
            
            return "That's an interesting question about who invented {$thing}. Many innovations have multiple contributors over time. Would you like to know about a specific invention?";
        }

        // What is / What are
        if (preg_match('/\bwhat is\b|\bwhat are\b/i', $this->question)) {
            $topics = [
                'gravity' => "Gravity is a force of attraction between any two masses in the universe. It's what keeps us on Earth and makes planets orbit the sun. Newton discovered its laws! 🍎🌍",
                'photosynthesis' => "Photosynthesis is how plants convert sunlight, water, and CO₂ into glucose and oxygen. It's essential for life on Earth! 🌱☀️",
                'evolution' => "Evolution is the process by which species change over generations through natural selection, adaptation, and genetic variation. Charles Darwin proposed the theory! 🦎➡️🐦",
                'democracy' => "Democracy is a form of government where citizens exercise power by voting. It comes from Greek words 'demos' (people) and 'kratos' (rule). 🗳️",
                'economy' => "An economy is a system of production, distribution, and consumption of goods and services in a society or region. 📈",
                'climate change' => "Climate change refers to long-term shifts in global temperatures and weather patterns, largely caused by human activities like burning fossil fuels. 🌍🌡️",
                'artificial intelligence' => "Artificial Intelligence (AI) is the simulation of human intelligence by machines, including learning, reasoning, and problem-solving. It powers systems like me! 🤖",
                'blockchain' => "Blockchain is a digital ledger that records transactions across multiple computers, making it secure and transparent. It powers cryptocurrencies like Bitcoin. ⛓️",
                'quantum physics' => "Quantum physics studies matter and energy at the smallest scales. It includes concepts like superposition and entanglement that challenge classical physics. ⚛️",
                'dna' => "DNA (Deoxyribonucleic Acid) is the molecule that carries genetic instructions for all living organisms. It's shaped like a double helix! 🧬",
                'internet' => "The Internet is a global network of interconnected computers that communicate using standardized protocols (TCP/IP). It revolutionized communication! 🌐",
                'school' => "A school is an educational institution where students learn various subjects, develop skills, and prepare for their future. It's essential for personal and societal development! 📚",
                'education' => "Education is the process of facilitating learning and acquiring knowledge, skills, values, and habits. It empowers individuals and transforms societies! 🎓",
            ];
            
            foreach ($topics as $topic => $answer) {
                if (stripos($this->questionLower, $topic) !== false) {
                    return $answer;
                }
            }
        }

        // When questions
        if (preg_match('/\bwhen\b/i', $this->question)) {
            $events = [
                'world war 2|ww2|wwii' => 'World War II lasted from September 1, 1939 to September 2, 1945. 🌍',
                'world war 1|ww1|wwi' => 'World War I lasted from July 28, 1914 to November 11, 1918. 🌍',
                'independence day|4th of july' => 'Independence Day in the United States is celebrated on July 4, 1776. 🇺🇸',
                'christmas' => 'Christmas is celebrated on December 25th every year. 🎄',
                'new year' => 'New Year\'s Day is January 1st each year. 🎉',
                'valentine' => 'Valentine\'s Day is February 14th. 💝',
                'halloween' => 'Halloween is celebrated on October 31st. 🎃',
            ];
            
            foreach ($events as $pattern => $answer) {
                if (preg_match('/' . $pattern . '/i', $this->questionLower)) {
                    return $answer;
                }
            }
        }

        // Where questions
        if (preg_match('/\bwhere\b/i', $this->question)) {
            if (preg_match('/\b(iss|international space station)\b/i', $this->questionLower)) {
                return "The International Space Station orbits Earth at an average altitude of about 400 km (250 miles), traveling at 28,000 km/h. It's a collaborative project between multiple countries! 🚀🌍";
            }
            if (preg_match('/\b(taj mahal)\b/i', $this->questionLower)) {
                return "The Taj Mahal is located in Agra, Uttar Pradesh, India. It was built by Mughal Emperor Shah Jahan in memory of his wife Mumtaz Mahal. 🕌";
            }
            if (preg_match('/\b(eiffel tower)\b/i', $this->questionLower)) {
                return "The Eiffel Tower is in Paris, France. It was built in 1889 and is one of the most recognizable landmarks in the world! 🗼";
            }
            if (preg_match('/\b(great wall)\b/i', $this->questionLower)) {
                return "The Great Wall of China stretches across northern China. It's one of the greatest architectural feats in history! 🇨🇳";
            }
        }

        return null;
    }

    private function checkEducation()
    {
        if (preg_match('/\b(study|learn|education|course|subject|exam|test|quiz|homework|assignment)\b/i', $this->questionLower)) {
            return "Education is the key to unlocking your potential! 📚 Here are some tips:\n\n✅ **Effective Study Tips:**\n• Create a study schedule\n• Take regular breaks\n• Use active recall techniques\n• Stay organized with notes\n• Practice past papers\n• Study in groups for difficult topics\n• Get enough sleep before exams\n\nWhat specific subject or topic would you like help with?";
        }

        if (preg_match('/\b(career|job|profession|work|future)\b/i', $this->questionLower)) {
            return "Building a successful career takes planning! 💼\n\n🎯 **Career Development Tips:**\n• Identify your strengths and interests\n• Set clear, achievable goals\n• Continuously learn and upskill\n• Network with professionals\n• Gain practical experience\n• Stay adaptable to change\n• Build a strong portfolio/resume\n\nWhat field are you interested in?";
        }

        return null;
    }

    private function checkScience()
    {
        if (preg_match('/\b(sun|solar|star)\b/i', $this->questionLower)) {
            return "The Sun is a star at the center of our solar system! ☀️\n\n🔥 **Sun Facts:**\n• It's 109 times wider than Earth\n• Surface temperature: 5,500°C\n• Core temperature: 15 million°C\n• It provides light and heat to all planets\n• It will burn for another 5 billion years\n• Made mostly of hydrogen and helium";
        }

        if (preg_match('/\b(moon|lunar)\b/i', $this->questionLower)) {
            return "The Moon is Earth's only natural satellite! 🌙\n\n🌙 **Moon Facts:**\n• About 384,400 km from Earth\n• 27.3 days to orbit Earth\n• Same side always faces Earth\n• Causes ocean tides\n• First humans landed in 1969 (Apollo 11)\n• No atmosphere or liquid water";
        }

        if (preg_match('/\b(planet|mars|jupiter|saturn|venus|mercury|uranus|neptune|earth)\b/i', $this->questionLower)) {
            return "Our solar system has 8 planets! 🪐\n\n🌍 **Terrestrial (Rocky):** Mercury, Venus, Earth, Mars\n🌟 **Gas Giants:** Jupiter, Saturn\n❄️ **Ice Giants:** Uranus, Neptune\n\nEarth is the only known planet with life! Each planet has unique characteristics and mysteries to explore.";
        }

        if (preg_match('/\b(water|h2o)\b/i', $this->questionLower)) {
            return "Water is essential for life! 💧\n\n💧 **Water Facts:**\n• Chemical formula: H₂O (2 hydrogen, 1 oxygen)\n• Covers 71% of Earth's surface\n• Exists in 3 states: solid (ice), liquid, gas (vapor)\n• The human body is ~60% water\n• Less than 1% of Earth's water is drinkable\n• Water freezes at 0°C and boils at 100°C";
        }

        if (preg_match('/\b(plant|tree|flower|nature|environment)\b/i', $this->questionLower)) {
            return "Plants are amazing living organisms! 🌱\n\n🌿 **Plant Facts:**\n• They produce oxygen through photosynthesis\n• There are over 390,000 plant species\n• Some live thousands of years\n• They can communicate with each other\n• Roots can sense gravity\n• Some plants eat insects (carnivorous)!\n\nPlants are crucial for our ecosystem!";
        }

        return null;
    }

    private function checkTechnology()
    {
        if (preg_match('/\b(computer|laptop|pc|desktop|mac|windows)\b/i', $this->questionLower)) {
            return "Computers are amazing machines! 💻\n\n💻 **Computer Basics:**\n• CPU = Brain (processes instructions)\n• RAM = Short-term memory\n• Storage = Long-term memory (HDD/SSD)\n• Input devices: Keyboard, mouse\n• Output devices: Monitor, speakers\n• Software tells hardware what to do\n\nWhat would you like to learn about computers?";
        }

        if (preg_match('/\b(programming|coding|code|developer|software|app|application)\b/i', $this->questionLower)) {
            return "Programming is creating instructions for computers! 💻\n\n🖥️ **Popular Programming Languages:**\n• Python - Great for beginners & AI\n• JavaScript - Web development\n• Java - Android & enterprise apps\n• PHP - Server-side web (like this system!)\n• C++ - Games & system software\n• Swift - iOS apps\n\n**Learning Tip:** Start with one language and practice daily! What would you like to build?";
        }

        if (preg_match('/\b(phone|mobile|smartphone|android|iphone|ios)\b/i', $this->questionLower)) {
            return "Smartphones are pocket computers! 📱\n\n📱 **Smartphone Facts:**\n• First iPhone released in 2007\n• Android launched in 2008\n• Modern phones have more power than early computers\n• Apps make them incredibly versatile\n• Average person checks phone 96 times/day!\n\nWhat's your favorite smartphone feature?";
        }

        if (preg_match('/\b(internet|website|web|online|browser|chrome|firefox)\b/i', $this->questionLower)) {
            return "The Internet connects the world! 🌐\n\n🌐 **Internet Facts:**\n• Invented in the 1960s (ARPANET)\n• Over 5 billion users worldwide\n• Information travels at light speed\n• Uses TCP/IP protocol\n• Web was invented by Tim Berners-Lee in 1989\n• Over 1.8 billion websites exist!\n\nThe Internet has transformed how we live, work, and learn!";
        }

        return null;
    }

    private function checkGeneralKnowledge()
    {
        if (preg_match('/\b(capital of|capital city)\b/i', $this->questionLower)) {
            $capitals = [
                'india' => 'New Delhi 🇮🇳',
                'usa|united states|america' => 'Washington, D.C. 🇺🇸',
                'uk|united kingdom|britain|england' => 'London 🇬🇧',
                'france' => 'Paris 🇫🇷',
                'germany' => 'Berlin 🇩🇪',
                'japan' => 'Tokyo 🇯🇵',
                'china' => 'Beijing 🇨🇳',
                'russia' => 'Moscow 🇷🇺',
                'australia' => 'Canberra 🇦🇺',
                'canada' => 'Ottawa 🇨🇦',
                'brazil' => 'Brasília 🇧🇷',
                'italy' => 'Rome 🇮🇹',
                'spain' => 'Madrid 🇪🇸',
                'egypt' => 'Cairo 🇪🇬',
                'south africa' => 'Pretoria, Cape Town, Bloemfontein 🇿🇦',
                'kerala' => 'Thiruvananthapuram 🌴',
            ];
            
            foreach ($capitals as $pattern => $capital) {
                if (preg_match('/' . $pattern . '/i', $this->questionLower)) {
                    return "The capital is **{$capital}**";
                }
            }
        }

        if (preg_match('/\b(population|how many people)\b/i', $this->questionLower)) {
            return "World population is approximately **8 billion people** (as of 2024)! 🌍\n\n📊 **Population Facts:**\n• India: ~1.4 billion (most populous)\n• China: ~1.4 billion\n• USA: ~340 million\n• Growing by ~70 million per year\n• Life expectancy: ~73 years globally";
        }

        if (preg_match('/\b(language|languages|speak|english|hindi|spanish|chinese|malayalam)\b/i', $this->questionLower)) {
            return "There are over 7,000 languages in the world! 🗣️\n\n🌍 **Most Spoken Languages:**\n1. Mandarin Chinese (~1.1 billion)\n2. Spanish (~460 million)\n3. English (~380 million native, 1.35 billion total)\n4. Hindi (~340 million)\n5. Arabic (~315 million)\n\nMalayalam is spoken by ~38 million people in Kerala, India! 🇮🇳";
        }

        if (preg_match('/\b(continent|continents|asia|europe|africa|america|australia|antarctica)\b/i', $this->questionLower)) {
            return "There are **7 continents** on Earth! 🌍\n\n🌏 **Continents by Size:**\n1. Asia (largest) - 44.6 million km²\n2. Africa - 30.3 million km²\n3. North America - 24.7 million km²\n4. South America - 17.8 million km²\n5. Antarctica - 14 million km²\n6. Europe - 10.1 million km²\n7. Australia (smallest) - 7.7 million km²";
        }

        if (preg_match('/\b(ocean|sea|pacific|atlantic|indian|arctic)\b/i', $this->questionLower)) {
            return "Earth has 5 major oceans! 🌊\n\n🌊 **Oceans:**\n1. Pacific (largest & deepest)\n2. Atlantic\n3. Indian\n4. Southern (Antarctic)\n5. Arctic (smallest & shallowest)\n\nOceans cover 71% of Earth's surface!";
        }

        return null;
    }

    private function checkAdvice()
    {
        if (preg_match('/\b(stress|anxiety|worried|depressed|sad|upset|feeling down|mental health)\b/i', $this->questionLower)) {
            return "I'm sorry you're feeling this way. 💙 Here are some tips:\n\n🧠 **Mental Health Tips:**\n• Talk to someone you trust\n• Practice deep breathing\n• Take breaks from screens\n• Exercise regularly\n• Get enough sleep\n• Consider professional help if needed\n• Remember: it's okay not to be okay\n\n**Important:** If you're in crisis, please contact a mental health professional or helpline in your area.";
        }

        if (preg_match('/\b(time management|productive|focus|concentration|schedule)\b/i', $this->questionLower)) {
            return "Time management is crucial! ⏰\n\n⏱️ **Productivity Tips:**\n• Use the Pomodoro Technique (25 min work, 5 min break)\n• Prioritize tasks (Eisenhower Matrix)\n• Eliminate distractions\n• Set specific, achievable goals\n• Review and adjust your schedule daily\n• Learn to say no to non-essential tasks\n• Use productivity apps\n\nYou've got this! 💪";
        }

        if (preg_match('/\b(health|fitness|exercise|workout|gym|diet|nutrition|healthy)\b/i', $this->questionLower)) {
            return "Health is wealth! 💪\n\n🏃 **Health Tips:**\n• Exercise 30 minutes daily\n• Eat fruits and vegetables\n• Drink 8 glasses of water\n• Sleep 7-9 hours\n• Limit processed foods\n• Practice good hygiene\n• Regular health checkups\n\nSmall changes make big differences! 🌟";
        }

        if (preg_match('/\b(money|finance|save|invest|budget|rich|wealth|income)\b/i', $this->questionLower)) {
            return "Financial literacy is important! 💰\n\n💵 **Money Management:**\n• Create a budget and track expenses\n• Save at least 20% of income\n• Build an emergency fund\n• Invest for long-term growth\n• Avoid unnecessary debt\n• Learn about compound interest\n• Diversify investments\n\nStart small, think big! 📈";
        }

        return null;
    }

    private function checkEntertainment()
    {
        if (preg_match('/\b(joke|funny|laugh|humor)\b/i', $this->questionLower)) {
            $jokes = [
                "Why don't scientists trust atoms? Because they make up everything! 😄",
                "Why did the scarecrow win an award? He was outstanding in his field! 🌾",
                "Why don't eggs tell jokes? They'd crack each other up! 🥚",
                "What do you call a fake noodle? An impasta! 🍝",
                "Why did the math book look sad? Because it had too many problems! 📚",
                "Why was the computer cold? It left its Windows open! 💻",
                "What did one ocean say to the other? Nothing, they just waved! 🌊",
                "Why don't skeletons fight? They don't have the guts! 💀",
                "What's orange and sounds like a parrot? A carrot! 🥕",
                "Why did the student eat his homework? The teacher said it was a piece of cake! 🍰",
            ];
            return $jokes[array_rand($jokes)] . "\n\nWant another joke? 😄";
        }

        if (preg_match('/\b(quote|inspiration|motivation|wisdom|encourage)\b/i', $this->questionLower)) {
            $quotes = [
                "\"Education is the most powerful weapon which you can use to change the world.\" - Nelson Mandela 🌍",
                "\"The beautiful thing about learning is that no one can take it away from you.\" - B.B. King 🎓",
                "\"Success is not final, failure is not fatal: it is the courage to continue that counts.\" - Winston Churchill 💪",
                "\"The mind is not a vessel to be filled but a fire to be kindled.\" - Plutarch 🔥",
                "\"Teaching is the greatest act of optimism.\" - Colleen Wilcox ✨",
                "\"Believe you can and you're halfway there.\" - Theodore Roosevelt 🌟",
                "\"The future belongs to those who believe in the beauty of their dreams.\" - Eleanor Roosevelt 💫",
            ];
            return $quotes[array_rand($quotes)] . "\n\nKeep going! 🌟";
        }

        if (preg_match('/\b(riddle|puzzle|brain teaser)\b/i', $this->questionLower)) {
            return "Here's a riddle for you! 🧩\n\n**Riddle:** I speak without a mouth and hear without ears. I have no body, but I come alive with wind. What am I?\n\n*Think about it...*\n\n**Answer:** An echo! 🎵\n\nWant another one?";
        }

        if (preg_match('/\b(story|tell me a story|narrate)\b/i', $this->questionLower)) {
            return "Here's a short story for you! 📖\n\n**The Star Student** ⭐\n\nOnce, a student struggled with mathematics. Every day after school, they practiced for just 30 minutes. Friends laughed and said, 'You'll never get it.'\n\nBut the student didn't give up. Day by day, week by week, concepts became clearer. After months of persistence, they scored the highest in the class!\n\n**Moral:** Consistency and determination beat natural talent every time. Never give up on your goals! 💪\n\nWant a different story?";
        }

        if (preg_match('/\b(game|play|fun|bored)\b/i', $this->questionLower)) {
            return "Let's play a quick game! 🎮\n\n**Word Association:** I'll say a word, you think of the first thing that comes to mind!\n\nHere's your word: **SCHOOL** 🏫\n\nWhat did you think of? Students? Teachers? Books? Friends?\n\nThe brain makes fascinating connections! 🧠✨";
        }

        return null;
    }

    private function getGenericResponse()
    {
        $responses = [
            "That's an interesting question! 🤔 Let me think... While I don't have a specific answer for that, I'd love to help with something else!\n\n**I can help you with:**\n📊 School data (students, teachers, classes)\n🧮 Math calculations\n📚 General knowledge\n💡 Advice and motivation\n😄 Jokes and fun\n\nWhat would you like to know?",

            "Great question! 💭 While I'm still learning about that specific topic, I can definitely help with many other things!\n\n**Try asking me about:**\n• School information (real-time data!)\n• Math problems\n• Science facts\n• Technology\n• Or just chat casually!\n\nWhat interests you?",

            "Hmm, that's a thoughtful question! 🎯\n\nI'm designed to help with school management queries and general conversation. For that specific topic, you might want to research further or ask a specialist!\n\n**Meanwhile, I can help with:**\n• Student/teacher/class data\n• Calculations\n• Study tips\n• General knowledge\n• Entertainment\n\nWhat can I assist with?",

            "I appreciate your curiosity! 🌟\n\nWhile I don't have detailed information on that particular question, I'm here to help with:\n\n✅ **School System:** Real-time data queries\n✅ **Learning:** Tips and guidance\n✅ **Knowledge:** Facts about various topics\n✅ **Support:** Advice and motivation\n\nWhat would you like to explore?",
        ];

        return $responses[array_rand($responses)];
    }
}
