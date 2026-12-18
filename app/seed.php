<?php
/** First-run content, taken from the SECGROW® Wealth page-content deck (v26, Dec 2026). Items marked [ ] need confirming before launch. */

$sec = function (array $items) {
    $h = '';
    $i = 1;
    foreach ($items as $title => $body) {
        $h .= '<h2 id="s' . $i . '"><span class="num">' . $i . '</span> ' . $title . '</h2>' . $body;
        $i++;
    }
    return $h;
};

return [
  'products' => [
    ['name' => 'Mutual Funds', 'slug' => 'mutual-funds', 'eyebrow' => 'MUTUAL FUNDS', 'short' => 'Many investors put their money together, and a SEBI-registered fund house invests it in shares, bonds or a mix of both.', 'regulator_tag' => 'AMFI · ARN-351468',
     'description' => 'A mutual fund collects money from many investors and invests it as described in the scheme’s official documents. It is managed by a SEBI-registered fund house (asset management company). Some schemes invest in shares (equity), some in bonds (debt), and some in a mix of both (hybrid). Each has a different level of risk. You can invest one amount at a time, or a fixed amount every month through a SIP (Systematic Investment Plan).',
     'min_investment' => 'Varies by scheme; set out in the scheme documents.',
     'points' => "What the scheme aims to do, and its risk label (the riskometer)\nCosts: the yearly charge (total expense ratio) and any charge for leaving early (exit load)\nHow easily you can take your money out, and how long the scheme is meant to be held\nTax, which differs by type of scheme",
     'footnote' => 'Distributed as an AMFI-registered Mutual Fund Distributor | ARN-351468. Investments made through us are in Regular Plans, which include our commission. Mutual Fund investments are subject to market risks, read all scheme related documents carefully.', 'visible' => 1, 'sort' => 1],
    ['name' => 'Specialised Investment Funds (SIFs)', 'slug' => 'sifs', 'eyebrow' => 'SPECIALISED INVESTMENT FUNDS', 'short' => 'A newer, SEBI-regulated type of fund from eligible fund houses, with more flexible ways of investing and higher risk.', 'regulator_tag' => 'AMFI · ARN-351468',
     'description' => 'SIFs are a SEBI-regulated category offered by eligible mutual funds. They are allowed more flexible ways of investing than regular mutual fund schemes, and suit investors who can take higher risk.',
     'min_investment' => 'As set by SEBI, currently ₹10 lakh per investor (PAN), across the SIF strategies of a fund house. Accredited investors (those who meet SEBI’s income or net worth conditions) may be exempt.',
     'points' => "How the fund invests, and its risk label (risk band)\nThe minimum amount and who can invest\nHow often you can withdraw, and how much notice you must give\nCosts, and the official offer documents",
     'footnote' => 'Distributed as an AMFI-registered SIF Distributor | ARN-351468. SIFs carry higher risk than regular mutual fund schemes. Please read all related documents carefully before investing.', 'visible' => 1, 'sort' => 2],
    ['name' => 'Portfolio Management Services (PMS)', 'slug' => 'pms', 'eyebrow' => 'PORTFOLIO MANAGEMENT SERVICES', 'short' => 'A SEBI-registered portfolio manager invests for you, and the shares are held in your own name.', 'regulator_tag' => 'APMI · APRN-10166',
     'description' => 'In PMS, a SEBI-registered portfolio manager invests your money in shares and other securities, following a stated approach. The investments are held in your own name.',
     'min_investment' => 'As set by SEBI, currently ₹50 lakh per client. Accredited investors (those who meet SEBI’s income or net worth conditions) may be exempt.',
     'points' => "How the manager invests, how many holdings there are, and the risk\nFees, including any fee linked to performance\nThe Disclosure Document and the client agreement",
     'footnote' => 'Distributed as an APMI-registered PMS Distributor | APRN-10166. Please read all related documents carefully before investing.', 'visible' => 1, 'sort' => 3],
    ['name' => 'Alternative Investment Funds (AIFs)', 'slug' => 'aifs', 'eyebrow' => 'ALTERNATIVE INVESTMENT FUNDS', 'short' => 'SEBI-registered private funds for larger investors, usually held for many years with limited ability to withdraw.', 'regulator_tag' => 'Distributed by us',
     'description' => 'AIFs are private funds registered with SEBI, in three categories (I, II and III). Your money usually stays invested for several years, and you may not be able to withdraw early.',
     'min_investment' => 'As set by SEBI, currently ₹1 crore, except for accredited investors (those who meet SEBI’s income or net worth conditions). Some categories have higher minimums.',
     'points' => "How long your money is locked in, and limits on withdrawing\nThe Private Placement Memorandum, the official offer document\nFees and expenses, and when your committed money will be called for",
     'footnote' => 'Investments in the securities market are subject to market risks. Please read all related documents carefully before investing.', 'visible' => 1, 'sort' => 4],
    ['name' => 'Eligible GIFT City (IFSC) investment products', 'slug' => 'gift-city', 'eyebrow' => 'GIFT CITY (IFSC)', 'short' => 'Investment products offered from GIFT City, Gujarat, India’s international financial centre.', 'regulator_tag' => 'For eligible investors',
     'description' => 'GIFT City in Gujarat is India’s international financial centre. Products offered there are regulated by its own regulator, IFSCA. They may let eligible investors invest in other countries, within the rules.',
     'min_investment' => 'Varies by product. Money sent abroad may count towards the yearly limit set by the Reserve Bank of India (the Liberalised Remittance Scheme) and other rules.',
     'points' => "Who can invest, and the rules for sending money abroad\nThe risk that exchange rates move against you\nTax; please consult a qualified tax professional",
     'footnote' => 'Offered subject to applicable requirements. Please read all related documents carefully before investing.', 'visible' => 0, 'sort' => 5],
  ],

  'tools' => [
    ['slug' => 'future-value-regular-investments', 'name' => 'Future Value of Regular Investments', 'common_name' => 'Commonly called a SIP calculator', 'question' => 'What could a fixed monthly amount grow to?', 'intro' => 'A SIP (Systematic Investment Plan) means investing a fixed amount in a mutual fund at regular intervals. This tool illustrates what a fixed monthly amount could grow to at an assumed rate.', 'page_title' => 'Future Value of Regular Investments (SIP Calculator) · SECGROWnomics', 'meta_desc' => 'See what a fixed monthly amount, such as a SIP in mutual funds, could grow to over time. Illustrative only.', 'sort' => 1],
    ['slug' => 'future-value', 'name' => 'Future Value', 'common_name' => 'Commonly called a lumpsum calculator', 'question' => 'What could a one-time amount grow to over time?', 'intro' => 'A lumpsum is a single, one-time investment. This tool illustrates what a one-time amount could grow to at an assumed rate.', 'page_title' => 'Future Value (Lumpsum Calculator) · SECGROWnomics', 'meta_desc' => 'See what a one-time amount could grow to over time. Illustrative only.', 'sort' => 2],
    ['slug' => 'present-value', 'name' => 'Present Value', 'common_name' => 'Present value calculator', 'question' => 'What is a future amount worth in today’s money?', 'intro' => 'Present value is what a future amount is worth today, after allowing for a rate of growth or inflation over the years in between.', 'page_title' => 'Present Value Calculator · SECGROWnomics', 'meta_desc' => 'Find out what a future amount is worth in today’s money.', 'sort' => 3],
    ['slug' => 'future-cost-of-a-goal', 'name' => 'Future Cost of a Goal', 'common_name' => 'Education, home or retirement cost calculator', 'question' => 'What might education, a home or retirement cost in future, after inflation?', 'intro' => 'Prices tend to rise over time. This calculator estimates what something that costs a given amount today might cost in future, at an assumed rate of inflation.', 'page_title' => 'Future Cost of a Goal (Education, Home, Retirement) · SECGROWnomics', 'meta_desc' => 'Estimate what a goal may cost in future after inflation. Illustrative only.', 'sort' => 4],
    ['slug' => 'purchasing-power', 'name' => 'Purchasing Power', 'common_name' => 'Commonly called an inflation calculator', 'question' => 'What will today’s money buy in future?', 'intro' => 'Inflation is the rise in prices over time, which reduces what a fixed amount of money can buy.', 'page_title' => 'Purchasing Power (Inflation Calculator) · SECGROWnomics', 'meta_desc' => 'See how inflation can change what today’s money buys.', 'sort' => 5],
    ['slug' => 'cost-of-waiting', 'name' => 'The Cost of Waiting', 'common_name' => 'Commonly called a cost of delay calculator', 'question' => 'How does starting later change the picture?', 'intro' => 'Compounding works over time, so the year in which regular investing begins can change the outcome. This tool compares starting now with starting later.', 'page_title' => 'The Cost of Waiting (Cost of Delay Calculator) · SECGROWnomics', 'meta_desc' => 'See how starting later can change an illustration.', 'sort' => 6],
    ['slug' => 'increasing-regular-investments', 'name' => 'Future Value of Increasing Regular Investments', 'common_name' => 'Commonly called a step-up SIP calculator', 'question' => 'What if the monthly amount rises each year?', 'intro' => 'A step-up SIP increases the monthly investment by a set percentage each year, for example in line with income.', 'page_title' => 'Future Value of Increasing Regular Investments (Step-up SIP Calculator) · SECGROWnomics', 'meta_desc' => 'See what a monthly amount that rises each year could grow to. Illustrative only.', 'sort' => 7],
    ['slug' => 'monthly-amount-for-a-goal', 'name' => 'Monthly Amount for a Goal', 'common_name' => 'Commonly called a goal SIP calculator', 'question' => 'What monthly amount might a future goal need?', 'intro' => 'Working back from a future amount, this tool illustrates the fixed monthly investment that would be needed at an assumed rate.', 'page_title' => 'Monthly Amount for a Goal (Goal SIP Calculator) · SECGROWnomics', 'meta_desc' => 'Estimate the monthly amount a future goal may need. Illustrative only.', 'sort' => 8],
    ['slug' => 'regular-withdrawals', 'name' => 'Regular Withdrawals', 'common_name' => 'Commonly called an SWP calculator', 'question' => 'How long could regular withdrawals last?', 'intro' => 'A Systematic Withdrawal Plan (SWP) means withdrawing a fixed amount from a mutual fund at regular intervals.', 'page_title' => 'Regular Withdrawals (SWP Calculator) · SECGROWnomics', 'meta_desc' => 'See how a corpus may change with fixed monthly withdrawals. Illustrative only.', 'sort' => 9],
    ['slug' => 'corpus-for-regular-expenses', 'name' => 'Corpus for Regular Expenses', 'common_name' => 'Commonly called a retirement corpus calculator', 'question' => 'What amount might future monthly expenses need?', 'intro' => 'This tool estimates the amount that may be needed at a future date to meet monthly expenses for a number of years, after inflation.', 'page_title' => 'Corpus for Regular Expenses (Retirement Corpus Calculator) · SECGROWnomics', 'meta_desc' => 'Estimate the amount future monthly expenses may need, after inflation. Illustrative only.', 'sort' => 10],
    ['slug' => 'annualised-growth-rate', 'name' => 'Annualised Growth Rate', 'common_name' => 'Commonly called a CAGR calculator', 'question' => 'What yearly rate links a starting and ending value?', 'intro' => 'CAGR (Compound Annual Growth Rate) is the steady yearly rate that would take a starting value to an ending value over a period.', 'page_title' => 'Annualised Growth Rate (CAGR Calculator) · SECGROWnomics', 'meta_desc' => 'Work out the compound annual growth rate between two values.', 'sort' => 11],
    ['slug' => 'time-to-double', 'name' => 'Time to Double', 'common_name' => 'Commonly called the rule of 72', 'question' => 'How long might it take for money to double?', 'intro' => 'The rule of 72 is a quick way to estimate doubling time: 72 divided by the yearly rate.', 'page_title' => 'Time to Double (Rule of 72) · SECGROWnomics', 'meta_desc' => 'Estimate how long money takes to double at an assumed rate.', 'sort' => 12],
    ['slug' => 'loan-emi', 'name' => 'Loan Instalment', 'common_name' => 'Commonly called an EMI calculator', 'question' => 'What is the monthly instalment on a loan?', 'intro' => 'An EMI (Equated Monthly Instalment) is the fixed monthly payment that repays a loan with interest over its term.', 'page_title' => 'Loan Instalment (EMI Calculator) · SECGROWnomics', 'meta_desc' => 'Work out the monthly instalment, total interest and total payment on a loan.', 'sort' => 13],
  ],

  'people' => [
    ['name' => 'Sujith Nair', 'role' => 'Founder and Director', 'credentials' => 'MBA, CFP®, CTEP®', 'photo' => '', 'bio' => '', 'din' => '', 'is_founder' => 1, 'visible' => 1, 'sort' => 1],
    ['name' => 'Indu Nair', 'role' => 'Director', 'credentials' => '', 'photo' => '', 'bio' => '', 'din' => '', 'is_founder' => 0, 'visible' => 1, 'sort' => 2],
  ],

  'faqs' => [
    ['Who is SECGROW® Wealth?', '<p>SECGROW® Wealth is the wealth distribution brand of Secgrow Wealth Private Limited, an AMFI-registered Mutual Fund Distributor and SIF Distributor (ARN-351468) and an APMI-registered PMS Distributor (APRN-10166).</p>'],
    ['Are you an investment adviser?', '<p>No. Secgrow Wealth Private Limited is a distributor of investment products and is not registered with SEBI as an Investment Adviser. It receives commissions from product providers.</p>'],
    ['How do I start investing through SECGROW® Wealth?', '<p>Send us an enquiry or call us. We will explain the steps, including KYC and the onboarding documents needed, and the investment choices available, with their risks and costs. <a href="/connect">Connect with us</a>.</p>'],
    ['What is KYC, and why is it needed?', '<p>Know Your Customer (KYC) is a one-time process, required by SEBI, that verifies your identity and address before you invest. You can check your KYC status on a KYC Registration Agency (KRA) website. See <a href="/investor-resources">Investor Resources</a>.</p>'],
    ['What is the difference between Direct and Regular plans?', '<p>Direct Plans carry no distribution commission. Regular Plans include a commission paid to the distributor, so their expense ratio is higher. Investments made through SECGROW® Wealth are in Regular Plans. See our <a href="/commission-disclosure">Commission Disclosure</a>.</p>'],
    ['Why are nominations important?', '<p>A nomination tells the fund house who should receive your investments if something happens to you, which can make the process easier for your family. It is worth reviewing nominations after major life events.</p>'],
    ['How do I redeem or switch an investment?', '<p>You can place requests through Client Login or by contacting us. Redemption proceeds are paid to your registered bank account, within the timelines set out in the scheme documents.</p>'],
    ['How can I see all my mutual fund holdings in one place?', '<p>Your Consolidated Account Statement (CAS) shows your mutual fund holdings across fund houses. You can request it through MF Central or the registrars, CAMS and KFintech.</p>'],
    ['Does SECGROW® Wealth guarantee returns?', '<p>No. Investments are subject to market risks, and returns are not guaranteed. Past performance may or may not be sustained in future.</p>'],
    ['How do I raise a complaint?', '<p>Write to grievance@secgrow.com or call +91 96381 88899. Details, including escalation options, are on the <a href="/connect#grievances">Connect page</a>.</p>'],
  ],

  'resources' => [
    ['AMFI', 'Daily NAVs, scheme information and investor awareness', 'amfiindia.com →', 'https://www.amfiindia.com'],
    ['SEBI investor website', 'Investor education and guidance from the regulator', 'investor.sebi.gov.in →', 'https://investor.sebi.gov.in'],
    ['MF Central', 'View holdings, request statements and update details', 'mfcentral.com →', 'https://www.mfcentral.com'],
    ['CAMS', 'Registrar statements and service requests', 'camsonline.com →', 'https://www.camsonline.com'],
    ['KFintech', 'Registrar statements and service requests', 'mfs.kfintech.com →', 'https://mfs.kfintech.com'],
    ['KYC status', 'Check your KYC status on a KYC Registration Agency (KRA) website', 'KRA websites →', 'https://www.cvlkra.com'],
    ['SEBI SCORES', 'Lodge a complaint with SEBI', 'scores.sebi.gov.in →', 'https://scores.sebi.gov.in'],
    ['SMART ODR', 'Online dispute resolution for securities market matters', 'smartodr.in →', 'https://smartodr.in'],
    ['AMFI Code of Conduct for MFDs', 'The code of conduct that mutual fund distributors follow', 'amfiindia.com →', 'https://www.amfiindia.com/distributor-corner/code-of-conduct'],
  ],

  'articles' => [
    ['number' => 7, 'slug' => '007-why-costs-matter', 'title' => 'Why costs matter over time', 'topic' => 'Investing Basics', 'read_time' => 3, 'related_tool' => 'future-value',
     'summary' => 'Every investment has a cost. Small yearly costs add up over long periods, so it helps to know what you are paying.',
     'pull_quote' => 'A cost you pay every year is small in one year and large over twenty.',
     'body' => '<p>Every investment product has a cost. In a mutual fund, the main cost is a yearly charge called the expense ratio. It is taken from the fund itself, so you do not see a separate bill. The value of your investment (the NAV) is shown after this cost.</p><h2>Why a small number matters</h2><p>A yearly cost of 1% sounds small. But it is charged every year, on your whole investment. Over many years, the total adds up.</p><h2>An illustrative example</h2><p>Suppose ₹1,00,000 stays invested for 20 years. At an assumed 10% a year it would become about ₹6.73 lakh. At an assumed 9% a year it would become about ₹5.60 lakh. The difference of one percentage point a year adds up to more than ₹1 lakh. These figures are illustrative only. They are not a forecast of returns.</p><h2>Costs to ask about</h2><ul><li><strong>Expense ratio:</strong> the yearly charge of the scheme.</li><li><strong>Exit load:</strong> a charge if you withdraw before a set period.</li><li><strong>Regular and Direct Plans:</strong> a Regular Plan includes the distributor’s commission, so its yearly cost is higher than the Direct Plan of the same scheme.</li><li><strong>Taxes:</strong> tax on gains reduces what you keep.</li></ul><p>Cost is one factor among several. Risk, the time you can stay invested and the service you need also matter. The costs of every scheme are published in its official documents and on the fund house website.</p><p>Sources: SEBI and AMFI investor education material.</p>'],
    ['number' => 8, 'slug' => '008-time-horizon', 'title' => 'Time horizon: how long can your money stay invested?', 'topic' => 'Investing Basics', 'read_time' => 3, 'related_tool' => 'future-cost-of-a-goal',
     'summary' => 'How long you can leave money invested is one of the most useful things to know before choosing where to put it.',
     'body' => '<p>Time horizon simply means how long your money can stay invested before you need it. It is one of the first things worth deciding, because different products are built for different lengths of time.</p><h2>Why it matters</h2><p>Investments linked to the share market can rise and fall sharply over short periods. Over longer periods, there is more time to recover from a fall, although there is never a guarantee. Money that you will need soon is usually better kept where its value changes less.</p><h2>A simple way to think about it</h2><ul><li><strong>Short term (up to about 3 years):</strong> money for a planned expense that is close, or for emergencies.</li><li><strong>Medium term (about 3 to 7 years):</strong> money for needs that are some years away.</li><li><strong>Long term (more than 7 years):</strong> money for distant needs, such as retirement.</li></ul><p>These bands are a general guide, not a rule. Every scheme states the period it is designed for in its official documents.</p><h2>Questions to ask yourself</h2><ul><li>When will I need this money?</li><li>Could I leave it invested if markets fell for a year or two?</li><li>Do I have separate money for emergencies?</li></ul><p>Sources: SEBI and AMFI investor education material.</p>'],
    ['number' => 9, 'slug' => '009-what-is-volatility', 'title' => 'What is volatility?', 'topic' => 'Risk and Return', 'read_time' => 3, 'related_tool' => '',
     'summary' => 'Volatility is how much the value of an investment moves up and down. Understanding it helps you stay calm when markets move.',
     'body' => '<p>Volatility means how much, and how quickly, the value of an investment moves up and down. An investment whose value changes a lot from month to month is called more volatile. One whose value changes little is less volatile.</p><h2>Volatility is not the same as loss</h2><p>A fall in value becomes an actual loss only if you sell at that lower value. This is why the length of time you can stay invested matters so much. However, values do not always recover, and no one can promise that they will.</p><h2>Where to see it</h2><p>Every mutual fund scheme carries a risk label called the riskometer. It has six levels, from Low to Very High. A scheme marked Very High can be expected to move up and down far more than one marked Low.</p><h2>Living with it</h2><ul><li>Decide in advance how long the money can stay invested.</li><li>Keep money for near-term needs separately.</li><li>Investing a fixed amount every month spreads your purchases over time, at high and low prices.</li><li>Look at your investments at regular intervals, not every day.</li></ul><p>Sources: SEBI and AMFI investor education material.</p>'],
    ['number' => 10, 'slug' => '010-compounding-explained', 'title' => 'Compounding, explained with a simple example', 'topic' => 'Long-term Investing', 'read_time' => 3, 'related_tool' => 'future-value',
     'summary' => 'Compounding is growth on growth. A simple example shows why time matters more than it first appears.',
     'pull_quote' => 'Compounding needs two things: growth, and time left alone.',
     'body' => '<p>Compounding means earning growth not only on the money you put in, but also on the growth you have already earned. It is often described as growth on growth.</p><h2>An illustrative example</h2><p>Suppose ₹1,00,000 grows at an assumed 8% a year.</p><ul><li>After 1 year it would be ₹1,08,000.</li><li>In the second year, the 8% applies to ₹1,08,000, not ₹1,00,000. It would become ₹1,16,640.</li><li>After 10 years it would be about ₹2.16 lakh.</li><li>After 20 years it would be about ₹4.66 lakh, more than double the 10-year figure.</li></ul><p>The second ten years add more than the first ten, even though nothing new was invested. These figures are illustrative only. They assume a steady rate, which real investments do not give. They are not a forecast of returns.</p><h2>What this means in practice</h2><ul><li>Time matters. Starting earlier gives growth more years to build on itself.</li><li>Staying invested matters. Taking money out early stops the process.</li><li>Real markets do not move in a straight line. Values can fall as well as rise.</li></ul><p>Sources: SEBI and AMFI investor education material.</p>'],
    ['number' => 11, 'slug' => '011-nominations', 'title' => 'Nominations: why they matter, and when to review them', 'topic' => 'Investor Awareness', 'read_time' => 3, 'related_tool' => '',
     'summary' => 'A nominee is the person who receives your investments if something happens to you. Naming one takes minutes and saves your family a lot of effort.',
     'body' => '<p>A nominee is the person you name to receive your investments if something happens to you. Naming one is called making a nomination.</p><h2>Why it matters</h2><p>If there is a nominee, the fund house can transfer the investments to that person with a few simple documents. If there is none, the family may need legal papers such as a succession certificate, which takes time and money.</p><h2>Good to know</h2><ul><li>You can name more than one nominee and decide the share of each. SEBI rules now allow up to ten.</li><li>You can change your nominees at any time.</li><li>You can also formally choose not to nominate.</li><li>A nominee receives the investments on behalf of the legal heirs. A nomination does not replace a Will. For questions on inheritance, speak to a qualified legal professional.</li></ul><h2>When to review</h2><ul><li>Marriage or divorce</li><li>Birth of a child</li><li>Death of a nominee</li><li>Any big change in the family</li></ul><p>You can check and update nominees through the fund house, its registrar (CAMS or KFintech), MF Central, or with our help.</p><p>Sources: SEBI circulars on nomination and AMFI investor education material.</p>'],
    ['number' => 12, 'slug' => '012-loss-aversion', 'title' => 'Loss aversion: why market falls can feel larger than gains', 'topic' => 'Investor Behaviour', 'read_time' => 3, 'related_tool' => 'cost-of-waiting',
     'summary' => 'Most of us feel a loss more strongly than a gain of the same size. Knowing this can help you make calmer decisions.',
     'pull_quote' => 'A fall of a given size often feels stronger than a rise of the same size.',
     'body' => '<p>Most people feel the pain of losing ₹10,000 more strongly than the pleasure of gaining ₹10,000. Researchers who study how people make money decisions call this loss aversion.</p><h2>How it shows up</h2><ul><li>When markets fall, there is a strong urge to stop a monthly investment or to sell.</li><li>People check their investments more often during a fall, which makes the worry stronger.</li><li>Some hold on to a poor investment only to avoid accepting a loss.</li></ul><h2>Why it matters</h2><p>Decisions taken in a hurry, at a moment of fear, may not match the reason you invested in the first place. A fall in value is not always a reason to act, and it is not always a reason to stay. What matters is whether your own situation, need or time frame has changed.</p><h2>What can help</h2><ul><li>Write down why you are investing and for how long.</li><li>Keep money for near-term needs separately.</li><li>Review at regular, planned intervals.</li><li>Talk it through before making a big change.</li></ul><p>Source: research on investor behaviour by Daniel Kahneman and Amos Tversky; SEBI investor education material.</p>'],
  ],

  'amcs' => ['360 ONE Mutual Fund', 'Aditya Birla Sun Life Mutual Fund', 'Angel One Mutual Fund', 'Axis Mutual Fund', 'Bajaj Finserv Mutual Fund', 'Bandhan Mutual Fund', 'Bank of India Mutual Fund', 'Baroda BNP Paribas Mutual Fund', 'Canara Robeco Mutual Fund', 'Capitalmind Mutual Fund', 'Choice Mutual Fund', 'DSP Mutual Fund', 'Edelweiss Mutual Fund', 'Franklin Templeton Mutual Fund', 'Groww Mutual Fund', 'HDFC Mutual Fund', 'Helios Mutual Fund', 'HSBC Mutual Fund', 'ICICI Prudential Mutual Fund', 'Invesco Mutual Fund', 'ITI Mutual Fund', 'Jio BlackRock Mutual Fund', 'JM Financial Mutual Fund', 'Kotak Mahindra Mutual Fund', 'LIC Mutual Fund', 'Mahindra Manulife Mutual Fund', 'Mirae Asset Mutual Fund', 'Motilal Oswal Mutual Fund', 'Navi Mutual Fund', 'Nippon India Mutual Fund', 'NJ Mutual Fund', 'Old Bridge Mutual Fund', 'PGIM India Mutual Fund', 'PPFAS Mutual Fund', 'Quant Mutual Fund', 'Quantum Mutual Fund', 'Samco Mutual Fund', 'SBI Mutual Fund', 'Shriram Mutual Fund', 'Sundaram Mutual Fund', 'Tata Mutual Fund', 'Taurus Mutual Fund', 'Trust Mutual Fund', 'Unifi Mutual Fund', 'Union Mutual Fund', 'UTI Mutual Fund', 'WhiteOak Capital Mutual Fund', 'Zerodha Mutual Fund'],

  'pages' => [
    ['slug' => 'commission-disclosure', 'title' => 'Commission Disclosure', 'eyebrow' => 'TRANSPARENCY', 'intro' => 'How Secgrow Wealth Private Limited is paid, stated plainly.', 'updated_label' => '', 'footer_group' => 'legal', 'sort' => 1,
     'meta_desc' => 'How Secgrow Wealth Private Limited is paid as a distributor.',
     'body' => '<h2>Our role</h2><p>Secgrow Wealth Private Limited is a distributor of investment products and is not registered with SEBI as an Investment Adviser. It receives commissions from product providers.</p>
<h2>How we are paid</h2><p>We are paid by product providers, such as asset management companies, portfolio managers and fund managers, when clients invest through us.</p><p>You do not pay us any fee. For mutual funds, the fund house pays us a small percentage of the value of your investment every year, for as long as you stay invested through us. This is called trail commission, and it is part of the yearly cost of the scheme. For PMS and AIFs, the provider pays us a commission or a share of its fees, as stated in its documents.</p>
<h2>Direct and Regular Plans</h2><p>Mutual fund schemes offer Direct Plans, which carry no distribution commission, and Regular Plans, through which distributors are paid. Investments made through SECGROW® Wealth are in Regular Plans. The yearly cost (expense ratio) of a Regular Plan is higher than that of the Direct Plan of the same scheme, because it includes the distributor’s commission.</p>
<h2>Commission details</h2><p>Details of the commission we receive on your investments are available on request.</p><p>Your Consolidated Account Statement, a single statement of all your mutual fund holdings, also shows the commission paid to distributors for each mutual fund scheme. AMFI publishes distributor commission data on <a href="https://www.amfiindia.com/distributor-corner/commission-details" target="_blank" rel="noopener">amfiindia.com</a>.</p>
<h2>Transaction charges</h2><p>[To be confirmed: whether Secgrow Wealth Private Limited has opted in or out of transaction charges on mutual fund purchases.]</p>
<h2>Related businesses</h2><p>SECGROW® Legacy is a separate business operated by Indu Nair as a sole proprietor. Indu Nair is a director of Secgrow Wealth Private Limited. Clients of SECGROW® Wealth are under no obligation to use SECGROW® Legacy, and Secgrow Wealth Private Limited does not receive any fee or commission for referring clients to it.</p>'],

    ['slug' => 'regulatory-disclosures', 'title' => 'Regulatory Disclosures', 'eyebrow' => 'REGISTRATION DETAILS', 'intro' => 'Who we are, what we are registered to do, how we are paid and what you should know before you invest.', 'updated_label' => '[Date to be inserted before publication]', 'footer_group' => 'legal', 'sort' => 2,
     'meta_desc' => 'Registration details and regulatory disclosures of Secgrow Wealth Private Limited.',
     'body' => '<h2>1. Who we are</h2>
<table><tr><th>Item</th><th>Details</th></tr>
<tr><td>Name of the company</td><td>{company_name}</td></tr>
<tr><td>Brand name</td><td>{brand_name}</td></tr>
<tr><td>Type of entity</td><td>Private limited company registered under the Companies Act, 2013</td></tr>
<tr><td>Company number (CIN)</td><td>{cin}</td></tr>
<tr><td>GST number (GSTIN)</td><td>{gstin}</td></tr>
<tr><td>Registered office</td><td>{address}</td></tr>
<tr><td>Email and phone</td><td>{email} · {phone}</td></tr></table>
<h2>2. Our registrations</h2>
<table><tr><th>Registered with</th><th>Registered as</th><th>Registration number</th><th>Validity</th></tr>
<tr><td>AMFI (Association of Mutual Funds in India)</td><td>AMFI-registered Mutual Fund Distributor and SIF Distributor</td><td>{arn}</td><td>First registered: {arn_initial_date}<br>Valid till: {arn_valid_till}</td></tr>
<tr><td>APMI (Association of Portfolio Managers in India)</td><td>APMI-registered PMS Distributor</td><td>{aprn}</td><td>Valid till: {aprn_valid_till}</td></tr></table>
<p>You can check our mutual fund registration on the <a href="https://www.amfiindia.com/locate-distributor" target="_blank" rel="noopener">AMFI website</a> by entering our registration number.</p>
<h2>3. What we do</h2>
<p>We are a distributor. This means we help you invest in products that are created and managed by other companies: mutual funds, Specialised Investment Funds (SIFs), Portfolio Management Services (PMS) and Alternative Investment Funds (AIFs). We explain how each product works, its risks and its costs, help you complete the paperwork, and support you after you invest.</p>
<h2>4. What we do not do</h2>
<ul>
<li>We are not registered with SEBI as an Investment Adviser. We do not give investment advice for a fee.</li>
<li>We do not manage your money. Your investment is held in your own name with the product provider.</li>
<li>We do not promise, assure or guarantee any return.</li>
<li>We do not accept cash. We never ask you to pay into the bank account of any individual. Payments go only to the mutual fund or product provider.</li>
<li>We never ask for your OTP, password or PIN.</li>
<li>We do not sell or recommend specific insurance products.</li>
</ul>
<h2>5. How we are paid</h2>
<p>{distributor_disclosure}</p>
<p>You do not pay us any fee. For mutual funds, the fund house pays us a commission for as long as you stay invested through us. This commission is part of the yearly cost of the scheme. Investments made through us are in Regular Plans. Every scheme also has a Direct Plan, which you can buy from the fund house without a distributor and which has a lower yearly cost. Full details are in our <a href="/commission-disclosure">Commission Disclosure</a>.</p>
<h2>6. How we work with you</h2>
<p>Before suggesting any product category, we ask about your needs, your experience and how much risk you are comfortable with, and we check that the product is suitable for you. The steps we follow, from your first meeting to regular reviews and record keeping, are set out in our <a href="/client-life-cycle-sop">Client Life Cycle SOP</a>.</p>
<h2>7. Rules we follow</h2>
<ul>
<li>The <a href="https://www.amfiindia.com/distributor-corner/code-of-conduct" target="_blank" rel="noopener">AMFI Code of Conduct for Mutual Fund Distributors</a> and AMFI guidelines.</li>
<li>SEBI regulations and circulars that apply to distributors of mutual funds, SIFs, PMS and AIFs, and APMI guidelines for PMS distributors.</li>
<li>Know Your Customer (identity check) and anti-money-laundering rules under the Prevention of Money Laundering Act, 2002.</li>
<li>The Digital Personal Data Protection Act, 2023, for the personal information you share with us. See our <a href="/privacy">Privacy Policy</a>.</li>
</ul>
<h2>8. Risks you should know</h2>
<p>Mutual Fund investments are subject to market risks, read all scheme related documents carefully.</p>
<p>Investments in the securities market are subject to market risks. Please read all related documents carefully before investing.</p>
<p>Past performance may or may not be sustained in future and is not a guarantee of any future returns.</p>
<p>The value of your investment can go down as well as up, and you may get back less than you invested. Mutual funds, SIFs, PMS and AIFs are not guaranteed or assured return products. Registration with AMFI or APMI does not guarantee the performance of any product.</p>
<h2>9. Documents to read before investing</h2>
<ul>
<li>Mutual funds and SIFs: the Scheme Information Document and the Key Information Memorandum. These are the official documents of the scheme, issued by the fund house.</li>
<li>PMS: the Disclosure Document and the client agreement of the portfolio manager.</li>
<li>AIFs: the Private Placement Memorandum, which is the official offer document of the fund.</li>
</ul>
<p>We will give you these documents, or the link to them, before you invest.</p>
<h2>10. Related business</h2>
<p>SECGROW® Legacy is a separate business operated by Indu Nair as a sole proprietor. Indu Nair is a director of Secgrow Wealth Private Limited. Clients of SECGROW® Wealth are under no obligation to use SECGROW® Legacy, and Secgrow Wealth Private Limited does not receive any fee or commission for referring clients to it.</p>
<h2>11. Your rights as an investor</h2>
<p>SEBI has published an Investor Charter for mutual fund investors. It explains your rights, your responsibilities and the service you can expect. You can read it on the <a href="https://investor.sebi.gov.in" target="_blank" rel="noopener">SEBI investor website</a> and on <a href="https://www.amfiindia.com" target="_blank" rel="noopener">amfiindia.com</a>.</p>
<h2>12. Complaints</h2>
<p>If you are unhappy with our service, please write to {griev_name} at <a href="mailto:{griev_email}">{griev_email}</a>. The full process, with timelines and the next steps if you are not satisfied, is on our <a href="/grievance-redressal">Grievance Redressal</a> page.</p>'],

    ['slug' => 'grievance-redressal', 'title' => 'Grievance Redressal', 'eyebrow' => 'INVESTOR GRIEVANCES', 'intro' => 'If something has gone wrong, tell us. This page explains how to complain, how long we take, and what you can do if you are not satisfied with our answer.', 'updated_label' => '[Date to be inserted before publication]', 'footer_group' => 'legal', 'sort' => 3,
     'meta_desc' => 'How to raise a complaint with Secgrow Wealth Private Limited, our timelines and the next steps if you are not satisfied.',
     'body' => '<h2>Our promise</h2>
<p>Every complaint is recorded, acknowledged and answered. Making a complaint is free, and it will never affect the service you receive from us.</p>
<h2>What you can complain about</h2>
<ul>
<li>A delay or mistake in a purchase, withdrawal, switch or SIP.</li>
<li>A delay or mistake in updating your details, such as bank account, address or nominee.</li>
<li>A statement or record you asked for and did not receive.</li>
<li>Information we gave you that was unclear, incomplete or wrong.</li>
<li>The conduct of any person working with us.</li>
<li>Any other concern about our service.</li>
</ul>
<h2>Step 1: Tell our Grievance Officer</h2>
<table><tr><th>Grievance Officer</th><td>{griev_name}</td></tr>
<tr><th>Email</th><td><a href="mailto:{griev_email}">{griev_email}</a></td></tr>
<tr><th>Phone</th><td>{griev_phone}</td></tr>
<tr><th>Post</th><td>{company_name}, {address}</td></tr>
<tr><th>Working hours</th><td>{griev_hours}</td></tr></table>
<p>Please tell us:</p>
<ul>
<li>Your name and mobile number or email.</li>
<li>Your folio number or account number, if you have one.</li>
<li>What happened, and on which date.</li>
<li>What you would like us to do.</li>
<li>Copies of any related documents.</li>
</ul>
<p>Please do not send passwords, OTPs or PINs. We will never ask for them.</p>
<h2>Step 2: What we do, and by when</h2>
<table><tr><th>What happens</th><th>By when</th></tr>
<tr><td>We confirm that we have received your complaint and give you a reference number.</td><td>Within {griev_ack_days} working days</td></tr>
<tr><td>We look into the matter and send you our answer in writing.</td><td>Within {griev_resolve_days} calendar days of receiving the complaint</td></tr>
<tr><td>If the matter needs action from a fund house or other product provider, we take it up with them for you and keep you informed.</td><td>Updates at least once every 7 days until it is closed</td></tr></table>
<h2>Step 3: If you are not satisfied with our answer</h2>
<p>You can move to the next level at any time if you do not hear from us within the time above, or if you are not satisfied with our answer.</p>
<table><tr><th>Level</th><th>Whom to contact</th><th>How</th></tr>
<tr><td>1</td><td>Grievance Officer: {griev_name}</td><td><a href="mailto:{griev_email}">{griev_email}</a> · {griev_phone}</td></tr>
<tr><td>2</td><td>{griev_escalation_name}</td><td><a href="mailto:{griev_escalation_email}">{griev_escalation_email}</a>, with your reference number</td></tr>
<tr><td>3</td><td>The fund house or product provider (asset management company, portfolio manager or fund manager), if the matter relates to their product or service</td><td>Contact details are in your account statement and on the provider’s website</td></tr>
<tr><td>4</td><td>AMFI, for complaints about a mutual fund distributor. APMI, for complaints about a PMS distributor.</td><td><a href="https://www.amfiindia.com" target="_blank" rel="noopener">amfiindia.com</a> · <a href="https://www.apmiindia.org" target="_blank" rel="noopener">apmiindia.org</a></td></tr>
<tr><td>5</td><td>SEBI, the market regulator, through its online complaint system called SCORES</td><td><a href="https://scores.sebi.gov.in" target="_blank" rel="noopener">scores.sebi.gov.in</a> · SEBI toll-free helpline 1800 266 7575 or 1800 22 7575</td></tr>
<tr><td>6</td><td>Online Dispute Resolution, a way to settle a dispute online through conciliation or arbitration, where applicable</td><td><a href="https://smartodr.in" target="_blank" rel="noopener">smartodr.in</a></td></tr></table>
<h2>Records</h2>
<p>We keep a register of every complaint, the action taken and the date it was closed. Complaints are reviewed by the directors so that the same problem does not happen again.</p>'],

    ['slug' => 'client-life-cycle-sop', 'title' => 'Client Life Cycle SOP', 'eyebrow' => 'STANDARD OPERATING PROCEDURE', 'intro' => 'The steps we follow with every client, from the first meeting to regular reviews and record keeping. SOP means Standard Operating Procedure: a written set of steps that we follow the same way each time.', 'updated_label' => '[Date to be inserted before publication]', 'footer_group' => 'legal', 'sort' => 4,
     'meta_desc' => 'The steps SECGROW® Wealth follows with every client: onboarding and KYC, risk assessment, transactions, reviews and record keeping.',
     'body' => '<p>{distributor_disclosure} The steps below are part of our distribution service. They are not a separate, paid advisory or planning service.</p>
<h2>1. Onboarding and KYC</h2>
<p>Onboarding means opening your account with us. KYC means Know Your Customer: a one-time identity and address check that the law requires before anyone can invest.</p>
<ul>
<li><strong>First conversation.</strong> We explain who we are, that we are a distributor, how we are paid, and the difference between Regular and Direct Plans.</li>
<li><strong>Identity check.</strong> We check whether your KYC is already complete. If it is not, we help you complete it with your PAN, Aadhaar or other accepted address proof, a photograph, and in-person or video verification.</li>
<li><strong>Your details.</strong> We record your bank account, mobile number, email, tax status and, for investments from abroad, the required FATCA declaration (a tax residency declaration).</li>
<li><strong>Nominee.</strong> We ask you to name a nominee, the person who should receive your investments if something happens to you, or to formally opt out.</li>
<li><strong>Checks we must make.</strong> We follow anti-money-laundering rules. We may ask about the source of funds, and we do not accept cash or third-party payments.</li>
<li><strong>Consent.</strong> We take your consent to use your personal information, as explained in our <a href="/privacy">Privacy Policy</a>.</li>
</ul>
<h2>2. Risk Assessment</h2>
<h3>2.1 Risk Profiling</h3>
<p>Risk profiling means understanding how much risk you are able and willing to take. We ask a set of written questions about your age, income, savings, loans, dependants, investment experience, how long you can stay invested, and how you would feel if your investment fell in value. Your answers place you in a risk group, from low to very high. We record the result, share it with you, and repeat the exercise at least once a year or when your situation changes.</p>
<h3>2.2 Suitability</h3>
<p>Suitability means matching the product to the person. We suggest a product category only when its risk level, shown on its risk label (the riskometer or risk band), its minimum investment and its holding period fit your risk group, your need and your time frame. We explain the features, risks, costs and exit terms in plain words, and we give you the official scheme documents. The final decision to invest is always yours.</p>
<h3>2.3 Unsuitability</h3>
<p>Sometimes a product you ask for does not fit your risk group or time frame. When this happens:</p>
<ul>
<li>We tell you clearly, in writing, that the product is not suitable for you and why.</li>
<li>We do not encourage the investment.</li>
<li>If you still wish to go ahead on your own decision, we ask for your written confirmation that you have understood the risks, and we keep it on record.</li>
<li>We do not offer products that you are not eligible for, such as products with a minimum investment set by SEBI that you do not meet.</li>
</ul>
<h3>2.4 Goal Planning</h3>
<p>We ask what you are investing for, such as a child’s education, a home or retirement, how much it may cost and when you will need the money. We use this to discuss a suitable time frame and amount to invest, using simple illustrations. These illustrations use assumed rates and are not a promise of returns. This discussion is part of our distribution service. It is not a comprehensive financial plan.</p>
<h2>3. Financial and Non-Financial Transactions</h2>
<p><strong>Financial transactions</strong> move money: a purchase, a SIP (regular monthly investment), a withdrawal (redemption), a switch between schemes, or a regular transfer or withdrawal plan.</p>
<ul>
<li>We act only on your instruction, given in writing, through Client Login or by another recorded method.</li>
<li>You approve each transaction yourself, usually with a one-time password sent to your own mobile or email. We never ask you to share it with us.</li>
<li>Money moves only between your own bank account and the fund house or product provider.</li>
<li>Before each purchase, we tell you that the scheme is a Regular Plan and share the commission we receive.</li>
<li>You receive a confirmation and an account statement directly from the fund house or its registrar.</li>
</ul>
<p><strong>Non-financial transactions</strong> change your details without moving money: a change of bank account, address, mobile number, email or nominee, a KYC update, or the transfer of investments to family after a death.</p>
<ul>
<li>We tell you which form and proofs are needed, submit the request and follow up until it is done.</li>
<li>Requests are normally submitted within 2 working days of receiving complete papers.</li>
</ul>
<h2>4. Review and Rebalancing</h2>
<p>A review means looking at your investments together. Rebalancing means bringing your mix of investments back to the level of risk you chose, after markets have moved it.</p>
<ul>
<li>We offer a review at least once a year, and also when your situation, your needs or your risk group changes.</li>
<li>In a review we look at what you hold, how it has done, whether it still fits your risk group and time frame, and whether your nominee and contact details are up to date.</li>
<li>We suggest a change only when there is a clear reason for you, and we explain the exit charges and taxes that may apply. We do not suggest switching just to create transactions.</li>
<li>No change is made without your instruction.</li>
</ul>
<h2>5. Documentation and Record Keeping</h2>
<ul>
<li>We keep your KYC papers, risk profile, suitability notes, any unsuitability confirmation, transaction instructions, review notes and complaints.</li>
<li>Records are kept for the period required by law, which is at least five years, and longer where the rules require it.</li>
<li>Records are stored securely, and only people who need them for your service can see them.</li>
<li>You can ask for a copy of your records at any time.</li>
<li>Your personal information is handled as described in our <a href="/privacy">Privacy Policy</a>.</li>
</ul>
<p>Questions about this procedure: <a href="mailto:{email}">{email}</a> · {phone}. Complaints: see <a href="/grievance-redressal">Grievance Redressal</a>.</p>'],

    ['slug' => 'disclaimer', 'title' => 'Disclaimer', 'eyebrow' => 'WEBSITE DISCLAIMER', 'intro' => '', 'updated_label' => '[Date to be inserted before publication]', 'footer_group' => 'legal', 'sort' => 5,
     'meta_desc' => 'Website disclaimer for wealth.secgrow.com.',
     'body' => '<p>{distributor_disclosure}</p><p>Information on this website, including articles and Time and Value tools, is for general information and investor education only. It is not investment, tax or legal advice, or a recommendation to buy, sell or hold any product, and it does not take account of any person’s circumstances.</p><p>Illustrations from the tools use assumed rates. They are not promises or projections of returns; actual returns may be higher or lower, and investments can lose value.</p><p>Mutual Fund investments are subject to market risks, read all scheme related documents carefully. Investments in the securities market are subject to market risks. Please read all related documents carefully before investing. Past performance may or may not be sustained in future and is not a guarantee of any future returns.</p><p>Registration granted by AMFI or APMI, or empanelment with any product provider, does not guarantee performance or provide any assurance of returns to investors.</p><p>Secgrow Wealth Private Limited does not offer or assure any fixed or guaranteed return, and does not accept cash or payments into any individual’s account. Investment payments go only to the product provider.</p>'],

    ['slug' => 'privacy', 'title' => 'Privacy Policy', 'eyebrow' => '', 'intro' => '', 'updated_label' => '[Date to be inserted before publication]', 'footer_group' => 'legal', 'sort' => 6,
     'meta_desc' => 'How wealth.secgrow.com handles information.',
     'body' => $sec([
        'About this website' => '<p>This is the website of SECGROW® Wealth, the wealth distribution brand of Secgrow Wealth Private Limited. It is owned and operated by Secgrow Wealth Private Limited (“the Company,” “we,” “us” or “our”).</p><p>Secgrow Wealth Private Limited<br>Registered Office: {address} · CIN: {cin}<br>Email: {email}<br>Phone: {phone}</p>',
        'Information we collect' => '<p>If you use our contact form, we collect the information you provide, which may include your name, enquiry category, preferred contact method, email address or mobile number, and any message you choose to send.</p><p>Our website hosting provider may also record technical information when you visit, such as your IP address, browser and device type, date and time of visit, and pages viewed. We use this information to operate, secure and maintain the website.</p><p>Please do not submit sensitive personal or financial information, such as PAN, Aadhaar, bank details, passwords or account credentials, through the contact form.</p>',
        'How we use your information' => '<p>We use contact-form information to: respond to your enquiry; direct it to the appropriate SECGROW® team; follow up with you using your chosen contact method; and maintain records of enquiries and responses.</p><p>We use technical information to operate, secure and maintain the website. We will use your details for marketing updates only if you separately choose to receive them. You may withdraw that choice by contacting us.</p>',
        'How we share information' => '<p>We may use website hosting, email or form-service providers to operate this website and process enquiries; they should handle personal information only to provide those services. If your enquiry concerns SECGROW® Legacy or another part of SECGROW®, we may direct it to the relevant team so they can respond. We do not use the contact form to collect investment or identity documents. If a matter requires sharing information with an external professional or service provider, we will explain this to you and seek any required permission.</p>',
        'Retention' => '<p>We keep enquiry information only for as long as needed to respond, manage the enquiry and meet applicable record-keeping requirements. Technical logs are retained according to the website host’s settings and our operational and security needs.</p>',
        'Cookies and similar technologies' => '<p>This website uses one strictly necessary cookie, to keep the contact form secure against misuse. It does not use advertising, analytics or tracking cookies. You can manage cookies through your browser settings.</p>',
        'External websites' => '<p>This website links to www.secgrow.com, the SECGROW® website; legacy.secgrow.com, the SECGROW® Legacy website; SECGROW® social media pages; and the Client Login platform, which is provided by a third-party service provider. If you are a client, information for onboarding, KYC and transactions is handled through separate client documentation and the relevant platforms, not through this website. Those websites and platforms may have their own privacy notices; please review them when you visit.</p>',
        'Security' => '<p>We use reasonable measures to protect information handled through this website. The website uses HTTPS. No method of online transmission or storage can be guaranteed to be completely secure.</p>',
        'Your requests and privacy contact' => '<p>You may contact us with questions or requests about personal information you have provided through this website, including to access, correct or erase it, or to withdraw consent. Privacy contact / Grievance Officer: {griev_name} · Email: {griev_email} · Phone: {griev_phone}</p>',
        'Changes to this policy' => '<p>We may update this policy as the website or our practices change. We will publish the latest version on this page and update the “Last updated” date.</p>',
        'Governing law' => '<p>This policy is governed by the laws of India, including the Digital Personal Data Protection Act, 2023 and rules made under it, to the extent applicable.</p>',
     ])],

    ['slug' => 'terms', 'title' => 'Terms of Use', 'eyebrow' => '', 'intro' => '', 'updated_label' => '[Date to be inserted before publication]', 'footer_group' => 'legal', 'sort' => 7,
     'meta_desc' => 'Terms for using wealth.secgrow.com, including our website disclaimer.',
     'body' => $sec([
        'About these terms' => '<p>These terms apply to your use of wealth.secgrow.com, owned and operated by Secgrow Wealth Private Limited. By using this website, you agree to them.</p>',
        'Information only' => '<p>Content on this website, including articles and Time and Value tools, is for general information and investor education. It is not investment, tax or legal advice, or a recommendation to buy, sell or hold any product.</p>',
        'Our role' => '<p>{distributor_disclosure}</p>',
        'No guarantee' => '<p>Investments are subject to market risks. Illustrations are not promises or projections of returns. We take care to keep information accurate and current, but do not guarantee its completeness or accuracy, and it may change without notice.</p>',
        'Your investment decisions' => '<p>Please read all scheme and offer documents carefully and consider your own circumstances before investing. For tax or legal matters, consult a qualified professional.</p>',
        'External links and Client Login' => '<p>Links to other websites, including the Client Login platform, are provided for convenience. Those websites have their own terms and policies, and we are not responsible for their content.</p>',
        'Intellectual property' => '<p>SECGROW® is a registered trademark. The logo, text, design and tools on this website may not be copied or used without written permission.</p>',
        'Limitation of liability' => '<p>To the extent permitted by law, Secgrow Wealth Private Limited is not liable for any loss arising from the use of, or reliance on, this website.</p>',
        'Changes to these terms' => '<p>We may update these terms from time to time. The latest version will always be published on this page.</p>',
        'Governing law and contact' => '<p>These terms are governed by the laws of India, and courts at [Ahmedabad, Gujarat] have jurisdiction. Questions: {email}. Grievances: {griev_email}.</p>',
     ])],
  ],
];
