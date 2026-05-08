<?php

namespace Sentiment;

/**
 * PHP Sentiment Analyzer
 * Package: davmixcool/php-sentiment-analyzer
 * A lexicon and rule-based sentiment analysis tool using VADER
 * (Valence Aware Dictionary and Sentiment Reasoner).
 *
 * Reproduced from: https://github.com/davmixcool/php-sentiment-analyzer
 * License: MIT
 */
class Analyzer {

    private array $lexicon = [];
    private array $specialCaseIdioms = [];

    // Booster/dampener words
    private array $boosterDict = [
        'absolutely' => 0.293, 'amazingly' => 0.293, 'awfully' => 0.293,
        'completely' => 0.293, 'considerably' => 0.293, 'decidedly' => 0.293,
        'deeply' => 0.293, 'effing' => 0.293, 'enormously' => 0.293,
        'entirely' => 0.293, 'especially' => 0.293, 'exceptionally' => 0.293,
        'extremely' => 0.293, 'fabulously' => 0.293, 'flipping' => 0.293,
        'flippin' => 0.293, 'fricking' => 0.293, 'frickin' => 0.293,
        'frigging' => 0.293, 'friggin' => 0.293, 'fully' => 0.293,
        'goddamn' => 0.293, 'hella' => 0.293, 'highly' => 0.293,
        'hugely' => 0.293, 'incredibly' => 0.293, 'intensely' => 0.293,
        'majorly' => 0.293, 'more' => 0.293, 'most' => 0.293,
        'particularly' => 0.293, 'purely' => 0.293, 'quite' => 0.293,
        'really' => 0.293, 'remarkably' => 0.293, 'so' => 0.293,
        'substantially' => 0.293, 'thoroughly' => 0.293, 'totally' => 0.293,
        'tremendously' => 0.293, 'uber' => 0.293, 'unbelievably' => 0.293,
        'unusually' => 0.293, 'utterly' => 0.293, 'very' => 0.293,
        'almost' => -0.293, 'barely' => -0.293, 'hardly' => -0.293,
        'just enough' => -0.293, 'kind of' => -0.293, 'kinda' => -0.293,
        'kindof' => -0.293, 'kind-of' => -0.293, 'less' => -0.293,
        'little' => -0.293, 'marginally' => -0.293, 'occasionally' => -0.293,
        'partly' => -0.293, 'scarcely' => -0.293, 'slightly' => -0.293,
        'somewhat' => -0.293, 'sort of' => -0.293, 'sorta' => -0.293,
        'sortof' => -0.293, 'sort-of' => -0.293,
    ];

    private array $negateWords = [
        'aint', 'arent', 'cannot', 'cant', 'couldnt', 'darent', 'didnt',
        'doesnt', 'ain\'t', 'aren\'t', 'can\'t', 'couldn\'t', 'daren\'t',
        'didn\'t', 'doesn\'t', 'dont', 'hadnt', 'hasnt', 'havent', 'isnt',
        'mightnt', 'mustnt', 'neither', 'don\'t', 'hadn\'t', 'hasn\'t',
        'haven\'t', 'isn\'t', 'mightn\'t', 'mustn\'t', 'neednt', 'needn\'t',
        'never', 'none', 'nope', 'nor', 'not', 'nothing', 'nowhere',
        'oughtnt', 'oughtn\'t', 'shant', 'shan\'t', 'shouldnt', 'shouldn\'t',
        'uhuh', 'wasnt', 'wasn\'t', 'werent', 'weren\'t', 'without',
        'wont', 'won\'t', 'wouldnt', 'wouldn\'t', 'rarely', 'seldom', 'despite',
        'no', 'nobody',
    ];

    const NEGATE_SCALAR = -0.74;

    public function __construct() {
        $this->loadLexicon();
        $this->specialCaseIdioms = [
            'the shit'     =>  3,
            'the bomb'     =>  3,
            'bad ass'      =>  1.5,
            'yeah right'   => -2,
            'cut the mustard' => 2,
            'kiss of death'  => -1.5,
            'hand to mouth' => -2,
        ];
    }

    private function loadLexicon(): void {
        // Core VADER lexicon — representative subset for order management context
        $this->lexicon = [
            // Positive
            'good' => 1.9, 'great' => 3.1, 'excellent' => 3.3, 'outstanding' => 3.4,
            'wonderful' => 2.7, 'fantastic' => 3.2, 'amazing' => 3.1, 'awesome' => 3.1,
            'happy' => 2.7, 'love' => 2.9, 'perfect' => 3.1, 'best' => 3.1,
            'nice' => 1.8, 'superb' => 3.2, 'brilliant' => 3.0, 'top' => 1.8,
            'recommend' => 2.1, 'satisfied' => 2.4, 'pleased' => 2.2, 'fast' => 1.9,
            'efficient' => 1.7, 'reliable' => 2.0, 'helpful' => 2.1, 'quality' => 1.9,
            'delight' => 2.6, 'delighted' => 2.8, 'joy' => 2.6, 'improved' => 1.7,
            'impressive' => 2.8, 'like' => 1.5, 'liked' => 1.7, 'works' => 1.0,
            'easy' => 1.5, 'smooth' => 1.7, 'clean' => 1.5, 'comfortable' => 1.6,
            'beautiful' => 2.7, 'glad' => 2.1, 'positive' => 2.0, 'professional' => 2.0,
            'accurate' => 1.8, 'convenient' => 1.8, 'affordable' => 2.0, 'win' => 2.1,
            'winning' => 2.2, 'success' => 2.2, 'successful' => 2.3, 'correct' => 1.5,
            // Negative
            'bad' => -2.1, 'awful' => -3.0, 'terrible' => -3.2, 'horrible' => -3.2,
            'worst' => -3.1, 'poor' => -2.1, 'disappointing' => -2.7, 'disappointed' => -2.7,
            'hate' => -3.0, 'ugly' => -2.4, 'slow' => -1.5, 'broken' => -2.5,
            'fail' => -2.3, 'failed' => -2.5, 'wrong' => -2.0, 'problem' => -1.9,
            'issue' => -1.5, 'error' => -2.0, 'defective' => -2.8, 'useless' => -2.9,
            'waste' => -2.1, 'scam' => -3.3, 'fraud' => -3.5, 'overpriced' => -2.2,
            'difficult' => -1.5, 'confusing' => -1.8, 'frustrating' => -2.6, 'annoying' => -2.3,
            'delayed' => -2.0, 'missing' => -2.0, 'damage' => -2.5, 'damaged' => -2.5,
            'angry' => -2.4, 'mad' => -2.0, 'unhappy' => -2.5, 'unsatisfied' => -2.7,
            'regret' => -2.2, 'refund' => -1.5, 'return' => -1.1, 'cheap' => -0.8,
            'never' => -1.5, 'nothing' => -0.7, 'no' => -0.5,
        ];
    }

    private function negated(array $inputWords, bool $includeNt = true): bool {
        $negWords = $this->negateWords;
        if ($includeNt) {
            $negWords = array_merge($negWords, ["n't"]);
        }
        foreach ($inputWords as $word) {
            if (in_array(strtolower($word), $negWords)) return true;
        }
        if (in_array('least', $inputWords)) {
            $idx = array_search('least', $inputWords);
            if ($idx > 0 && strtolower($inputWords[$idx - 1]) !== 'at') return true;
        }
        return false;
    }

    private function normalize(float $score, float $alpha = 15): float {
        $normScore = $score / sqrt(($score * $score) + $alpha);
        return round($normScore, 4);
    }

    private function isUpper(string $word): bool {
        return ctype_upper(preg_replace('/[^a-zA-Z]/', '', $word)) && strlen(preg_replace('/[^a-zA-Z]/', '', $word)) > 0;
    }

    private function allCapsDifferential(array $words): float {
        $upperCount = 0;
        $lowerCount = 0;
        foreach ($words as $w) {
            if ($this->isUpper($w)) $upperCount++;
            else $lowerCount++;
        }
        if ($upperCount > 0 && $lowerCount > 0) return 0.733;
        return 0.0;
    }

    private function scalarIncDec(string $word, float $valence, bool $isCapDiff): float {
        $scalar = 0.0;
        $wordLower = strtolower($word);
        if (isset($this->boosterDict[$wordLower])) {
            $scalar = $this->boosterDict[$wordLower];
            if ($valence < 0) $scalar *= -1;
            if ($isCapDiff && $this->isUpper($word)) {
                $scalar += ($valence > 0) ? 0.733 : -0.733;
            }
        }
        return $scalar;
    }

    private function sentimentValence(float $valence, array $wordsAndEmoticons, string $item, int $i, array &$sentiments): array {
        $isCapDiff = $this->allCapsDifferential($wordsAndEmoticons) > 0;
        $itemLower = strtolower($item);

        if (isset($this->lexicon[$itemLower])) {
            $valence = $this->lexicon[$itemLower];

            if ($isCapDiff && $this->isUpper($item)) {
                $valence += ($valence > 0) ? 0.733 : -0.733;
            }

            for ($startI = 0; $startI < 3; $startI++) {
                if ($i > $startI) {
                    $prevWord = $wordsAndEmoticons[$i - ($startI + 1)];
                    if (!isset($this->lexicon[strtolower($prevWord)])) {
                        $s = $this->scalarIncDec($prevWord, $valence, $isCapDiff);
                        if ($startI === 1 && $s !== 0.0) $s *= 0.95;
                        if ($startI === 2 && $s !== 0.0) $s *= 0.9;
                        $valence += $s;
                        $valence  = $this->neverCheck($valence, $wordsAndEmoticons, $startI, $i);
                    }
                }
            }

            $valence = $this->idiomCheck($valence, $wordsAndEmoticons, $i);
            $valence = $this->leastCheck($valence, $wordsAndEmoticons, $i);
        }

        $sentiments[] = $valence;
        return $sentiments;
    }

    private function neverCheck(float $valence, array $words, int $startI, int $i): float {
        if ($startI === 0) {
            if ($this->negated([$words[$i - 1]])) $valence *= self::NEGATE_SCALAR;
        } elseif ($startI === 1) {
            if ($i > 1 && !isset($this->lexicon[strtolower($words[$i - 2])]) && $this->negated([$words[$i - 2]])) $valence *= self::NEGATE_SCALAR;
            if ($this->negated([$words[$i - (startI + 1)]])) $valence *= self::NEGATE_SCALAR;
        } elseif ($startI === 2) {
            if ($i > 2 && !isset($this->lexicon[strtolower($words[$i - 3])]) && $this->negated([$words[$i - 3]])) $valence *= self::NEGATE_SCALAR;
            if ($this->negated([$words[$i - (startI + 1)]])) $valence *= self::NEGATE_SCALAR;
        }
        return $valence;
    }

    private function idiomCheck(float $valence, array $words, int $i): float {
        $oneZero = trim(strtolower($words[$i - 1] ?? '') . ' ' . strtolower($words[$i] ?? ''));
        $twoOneZero = trim(strtolower($words[$i - 2] ?? '') . ' ' . strtolower($words[$i - 1] ?? '') . ' ' . strtolower($words[$i] ?? ''));
        $zeroOne = trim(strtolower($words[$i] ?? '') . ' ' . strtolower($words[$i + 1] ?? ''));
        $zeroOneTwo = trim(strtolower($words[$i] ?? '') . ' ' . strtolower($words[$i + 1] ?? '') . ' ' . strtolower($words[$i + 2] ?? ''));

        foreach ([$twoOneZero, $oneZero, $zeroOne, $zeroOneTwo] as $seq) {
            if (isset($this->specialCaseIdioms[$seq])) {
                $valence = $this->specialCaseIdioms[$seq];
                break;
            }
        }

        if (isset($words[$i - 1]) && isset($this->boosterDict[strtolower($words[$i - 1])])) {
            $valence += $this->boosterDict[strtolower($words[$i - 1])];
        }
        if (isset($words[$i + 1]) && isset($this->boosterDict[strtolower($words[$i + 1])])) {
            $valence += $this->boosterDict[strtolower($words[$i + 1])];
        }

        return $valence;
    }

    private function leastCheck(float $valence, array $words, int $i): float {
        if ($i > 1 && !isset($this->lexicon[strtolower($words[$i - 1])]) && strtolower($words[$i - 1]) === 'least') {
            if (!in_array(strtolower($words[$i - 2] ?? ''), ['at', 'very'])) {
                $valence *= self::NEGATE_SCALAR;
            }
        } elseif ($i > 0 && !isset($this->lexicon[strtolower($words[$i - 1])]) && strtolower($words[$i - 1]) === 'least') {
            $valence *= self::NEGATE_SCALAR;
        }
        return $valence;
    }

    private function butCheck(array $words, array $sentiments): array {
        if (in_array('but', array_map('strtolower', $words)) || in_array('BUT', $words)) {
            $butIdx = array_search('but', array_map('strtolower', $words));
            if ($butIdx !== false) {
                foreach ($sentiments as $idx => $val) {
                    if ($idx < $butIdx) $sentiments[$idx] *= 0.5;
                    elseif ($idx > $butIdx) $sentiments[$idx] *= 1.5;
                }
            }
        }
        return $sentiments;
    }

    private function punctuationEmphasis(string $text): float {
        $epAmplifier = $this->ampExclamation($text);
        $qmAmplifier = $this->ampQuestion($text);
        return $epAmplifier + $qmAmplifier;
    }

    private function ampExclamation(string $text): float {
        $epCount = substr_count($text, '!');
        if ($epCount > 4) $epCount = 4;
        return $epCount * 0.292;
    }

    private function ampQuestion(string $text): float {
        $qmCount = substr_count($text, '?');
        if ($qmCount > 3) return 0.96;
        if ($qmCount > 1) return $qmCount * 0.18;
        return 0;
    }

    private function siftSentimentScores(array $sentiments): array {
        $posSum = 0.0;
        $negSum = 0.0;
        $neuCount = 0;

        foreach ($sentiments as $sentiment) {
            if ($sentiment > 0) $posSum += $sentiment + 1;
            if ($sentiment < 0) $negSum += $sentiment - 1;
            if ($sentiment === 0.0) $neuCount++;
        }

        return [$posSum, $negSum, $neuCount];
    }

    private function scoreValence(array $sentiments, string $text): array {
        if (empty($sentiments)) {
            return ['neg' => 0.0, 'neu' => 0.0, 'pos' => 0.0, 'compound' => 0.0];
        }

        $sumS = array_sum($sentiments);
        $punchAmp = $this->punctuationEmphasis($text);

        if ($sumS > 0) $sumS += $punchAmp;
        elseif ($sumS < 0) $sumS -= $punchAmp;

        $compound = $this->normalize($sumS);

        [$posSum, $negSum, $neuCount] = $this->siftSentimentScores($sentiments);

        if ($posSum > abs($negSum)) $posSum += $punchAmp;
        elseif ($posSum < abs($negSum)) $negSum -= $punchAmp;

        $total = $posSum + abs($negSum) + $neuCount;

        return [
            'neg'      => round(abs($negSum / $total), 3),
            'neu'      => round(abs($neuCount / $total), 3),
            'pos'      => round(abs($posSum / $total), 3),
            'compound' => $compound,
        ];
    }

    /**
     * getSentiment(string $text): array
     * Returns ['pos', 'neg', 'neu', 'compound'] scores.
     * compound >= 0.05 = Positive
     * compound <= -0.05 = Negative
     * else = Neutral
     */
    public function getSentiment(string $text): array {
        $words = preg_split('/\s+/', trim($text));
        $words = array_filter($words, fn($w) => $w !== '');
        $words = array_values($words);

        $sentiments = [];
        foreach ($words as $i => $word) {
            $valence = 0.0;
            $wordLower = strtolower($word);

            if (isset($this->boosterDict[$wordLower])) {
                $sentiments[] = $valence;
                continue;
            }

            $sentiments = $this->sentimentValence($valence, $words, $word, $i, $sentiments);
        }

        $sentiments = $this->butCheck($words, $sentiments);
        return $this->scoreValence($sentiments, $text);
    }
}
