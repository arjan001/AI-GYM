<?php

namespace App\Services;

class MessageTemplates
{
    public static function get(string $key, string $locale = 'en', array $params = []): string
    {
        $messages = self::getMessages($locale);
        $message = $messages[$key] ?? $messages['unknown'];
        
        foreach ($params as $param => $value) {
            $message = str_replace("{{$param}}", $value, $message);
        }
        
        return $message;
    }
    
    private static function getMessages(string $locale): array
    {
        return match($locale) {
            'nl' => self::getDutchMessages(),
            default => self::getEnglishMessages(),
        };
    }
    
    private static function getEnglishMessages(): array
    {
        return [
            'start' => "Hello! I'm your WhatsApp fitness coach. Do you want to continue? Reply yes or no.",
            'consent' => "Do you accept our terms and privacy policy? Reply yes or no.",
            'locale' => "Choose your language. Reply en or nl.",
            'goal' => "What is your main goal? Reply strength, mobility, fat loss, or rehab.",
            'nickname' => "Choose a nickname. Your trainer will use this name.",
            'sex' => "What is your sex? Reply male, female, or other.",
            'dob' => "What is your date of birth? Example: 1993 04 12",
            'height' => "What is your height in centimeters? Example: 180",
            'weight' => "What is your weight in kilograms? Example: 78",
            'activity' => "From 1 to 10, how active are you now? 1 is sitting a lot, 3 is walking 10k steps daily, 7 is running often, 10 is athlete.",
            'selfie_menu' => "Do you want to upload a selfie to create an AI trainer that looks like you? Reply yes or no.",
            'selfie_wait' => "Send one selfie now or type skip. You can do this later from menu.",
            'plan_preview' => "Today's plan:\n• Warm up: 3 minutes\n• Block 1: Goblet squat 3 x 10\n• Block 2: Plank 3 x 30 seconds\n• Cool down: 2 minutes\n\nType ready to start or change to change goal.",
            'exercise_card' => "{{exercise_name}}\n{{sets}} x {{reps}} reps. Rest {{rest}} seconds\n\nTip: {{tip}}\n\nReply 1-10 after the set (1=easy, 10=very hard)",
            'adapt_hard' => "Score {{score}} received. Next set {{sets}} x {{reps}}. Rest {{rest}} seconds.",
            'adapt_easy' => "Score {{score}} received. Next set {{sets}} x {{reps}}. Rest {{rest}} seconds.",
            'end_session' => "Done! Total {{minutes}} minutes. Trainer {{trainer_name}}. Type menu for options.",
            'menu' => "Options:\n1. Start new session\n2. Change goal\n3. Profile\n4. AI trainer selfie\n5. Reset trainer\n6. Pause",
            'unknown' => "I didn't understand that. Please try again.",
        ];
    }
    
    private static function getDutchMessages(): array
    {
        return [
            'start' => "Hallo! Ik ben je WhatsApp fitness coach. Wil je doorgaan? Antwoord ja of nee.",
            'consent' => "Accepteer je onze voorwaarden en privacybeleid? Antwoord ja of nee.",
            'locale' => "Kies je taal. Antwoord en of nl.",
            'goal' => "Wat is je hoofddoel? Antwoord kracht, mobiliteit, vetverlies of revalidatie.",
            'nickname' => "Kies een bijnaam. Je trainer zal deze naam gebruiken.",
            'sex' => "Wat is je geslacht? Antwoord man, vrouw of anders.",
            'dob' => "Wat is je geboortedatum? Voorbeeld: 1993 04 12",
            'height' => "Wat is je lengte in centimeters? Voorbeeld: 180",
            'weight' => "Wat is je gewicht in kilogram? Voorbeeld: 78",
            'activity' => "Van 1 tot 10, hoe actief ben je nu? 1 is veel zitten, 3 is 10k stappen per dag, 7 is vaak rennen, 10 is atleet.",
            'selfie_menu' => "Wil je een selfie uploaden om een AI trainer te maken die op je lijkt? Antwoord ja of nee.",
            'selfie_wait' => "Stuur nu een selfie of typ overslaan. Je kunt dit later doen via het menu.",
            'plan_preview' => "Plan van vandaag:\n• Opwarmen: 3 minuten\n• Blok 1: Goblet squat 3 x 10\n• Blok 2: Plank 3 x 30 seconden\n• Afkoelen: 2 minuten\n\nTyp klaar om te beginnen of verander om doel te wijzigen.",
            'exercise_card' => "{{exercise_name}}\n{{sets}} x {{reps}} herhalingen. Rust {{rest}} seconden\n\nTip: {{tip}}\n\nAntwoord 1-10 na de set (1=makkelijk, 10=zeer moeilijk)",
            'adapt_hard' => "Score {{score}} ontvangen. Volgende set {{sets}} x {{reps}}. Rust {{rest}} seconden.",
            'adapt_easy' => "Score {{score}} ontvangen. Volgende set {{sets}} x {{reps}}. Rust {{rest}} seconden.",
            'end_session' => "Klaar! Totaal {{minutes}} minuten. Trainer {{trainer_name}}. Typ menu voor opties.",
            'menu' => "Opties:\n1. Start nieuwe sessie\n2. Verander doel\n3. Profile\n4. AI trainer selfie\n5. Reset trainer\n6. Pause",
            'unknown' => "Ik begreep dat niet. Probeer het opnieuw.",
        ];
    }
}