<?php
/**
 * First-run content for the Client Life Cycle SOP. Each entry is one section, editable in admin under "Client Life Cycle SOP sections".
 * A number with a dot (2.1) is shown as a sub-section of its main section (2).
 */
return [
  ['number' => '1', 'title' => 'Onboarding and KYC',
   'summary' => 'How we start with a new client: who we are, how we are paid, the identity check that the law requires (KYC, Know Your Customer), and opening the account.',
   'body' => <<<'HTML'
<h4>Purpose</h4>
<p>To make sure every new client knows who they are dealing with, is correctly identified as the law requires, and has an account opened with complete and correct details.</p>
<h4>Who is responsible</h4>
<p>The person serving you (your relationship manager) carries out the steps. The operations desk checks the papers. A Director approves any case that needs extra checks.</p>
<h4>Steps we follow</h4>
<ol>
<li><strong>Introduction and disclosures.</strong> In the first meeting or call we tell you that {company_name} is a distributor and not an investment adviser, share our registration numbers, and explain that we are paid commission by the product providers. We explain the difference between a Regular Plan (bought through a distributor, with commission included in the cost) and a Direct Plan (bought from the fund house without a distributor).</li>
<li><strong>Understanding who the investor is.</strong> We note whether the investment is for an individual, a minor through a guardian, joint holders, a Hindu Undivided Family, a company, a trust or a non-resident Indian, because the papers needed are different for each.</li>
<li><strong>KYC check.</strong> We check your KYC status with your PAN on the KYC registration agency records. If the status is validated, no new KYC is needed. If it is on hold, registered with missing details, or not done, we help you complete or update it.</li>
<li><strong>Completing KYC where needed.</strong> We collect the KYC form, PAN, an officially accepted address proof such as Aadhaar, passport, voter identity card or driving licence, and a photograph. Verification is done in person or by video, as the rules allow. We see the originals or use digital verification.</li>
<li><strong>Account details.</strong> We record your bank account with a cancelled cheque or bank statement as proof, your own mobile number and email address, your tax status, and your tax residency declaration (FATCA and CRS), which states the countries where you pay tax.</li>
<li><strong>Nomination.</strong> We ask you to name one or more nominees, with each person’s share, or to sign a clear opt-out. A nominee is the person who receives the investments if something happens to you.</li>
<li><strong>Checks against money laundering.</strong> We confirm that the money will come from your own bank account. We do not accept cash or payments from another person’s account. For large or unusual amounts we may ask about the source of funds. We check whether the investor holds, or is closely related to someone who holds, a senior public position, since such cases need a Director’s approval.</li>
<li><strong>Consent.</strong> We take your consent to collect and use your personal information for serving you, as described in our <a href="/privacy">Privacy Policy</a>, and we record whether you wish to receive updates from us.</li>
<li><strong>Account opening.</strong> We open your investment account and your Client Login, and we confirm to you in writing that onboarding is complete.</li>
</ol>
<h4>Timelines</h4>
<ul>
<li>We check your KYC status within 1 working day of receiving your PAN.</li>
<li>We submit complete KYC papers within 2 working days of receiving them.</li>
<li>We open your account within 2 working days after KYC is validated.</li>
</ul>
<h4>Records we keep</h4>
<ul>
<li>A note of the disclosures made to you and the date.</li>
<li>KYC form and proofs, bank proof, tax residency declaration, nomination or opt-out.</li>
<li>Your consent, and any extra checks and approvals.</li>
</ul>
<h4>What we do not do</h4>
<ul>
<li>We do not start any investment before KYC is validated.</li>
<li>We do not accept cash, or payment from an account that is not yours.</li>
<li>We do not fill in or sign any form on your behalf, and we never ask for your passwords or one-time passwords.</li>
</ul>
HTML],

  ['number' => '2', 'title' => 'Risk Assessment',
   'summary' => 'Before any product category is discussed, we understand how much risk you can and want to take, and what you are investing for. This section has four parts.',
   'body' => <<<'HTML'
<p>Risk assessment is done for every client before the first investment and is repeated regularly. It has four parts: risk profiling, suitability, unsuitability and goal planning. Each part is described below. All four are part of our distribution service. They are not a separate, paid advisory service.</p>
HTML],

  ['number' => '2.1', 'title' => 'Risk Profiling',
   'summary' => 'Understanding how much risk you are able and willing to take, and recording it.',
   'body' => <<<'HTML'
<h4>Purpose</h4>
<p>To place every client in a risk group, based on written answers, so that only product categories that fit that group are suggested.</p>
<h4>Who is responsible</h4>
<p>Your relationship manager conducts the exercise. The operations desk checks that it is complete before any investment is processed.</p>
<h4>Steps we follow</h4>
<ol>
<li><strong>Questionnaire.</strong> You answer a standard set of written questions. They cover two things. The first is your ability to take risk: age, income and its stability, savings, loans, dependants, emergency money set aside, and insurance cover. The second is your willingness to take risk: investment experience, how long you can stay invested, and how you would react if your investment fell sharply in value.</li>
<li><strong>Scoring.</strong> Each answer carries a score. The total places you in one of five risk groups: Conservative, Moderately Conservative, Moderate, Moderately Aggressive or Aggressive.</li>
<li><strong>The lower of the two.</strong> Where your ability and your willingness differ, we use the lower of the two. For example, a person who is willing to take high risk but has unstable income is placed in a lower group.</li>
<li><strong>Sharing the result.</strong> We explain the result to you in plain words and what it means for the kinds of products that fit you. You confirm it by signature or by an electronic confirmation.</li>
<li><strong>If you disagree.</strong> You may ask for the questionnaire to be repeated. We do not change a result without fresh answers from you.</li>
<li><strong>Repeating the exercise.</strong> We repeat risk profiling at least once every 12 months. We also repeat it when your life changes in a way that matters, for example marriage, a child, retirement, a job change, a large loan, an inheritance or a serious illness.</li>
</ol>
<h4>Timelines</h4>
<ul>
<li>Completed before the first investment.</li>
<li>Repeated at least once every 12 months, and within 15 days of our learning about a major change in your situation.</li>
</ul>
<h4>Records we keep</h4>
<ul>
<li>Your answers, the score, the risk group and the date.</li>
<li>Your confirmation of the result.</li>
<li>Every earlier risk profile, so that changes over time can be seen.</li>
</ul>
<h4>What we do not do</h4>
<ul>
<li>We do not fill in the answers for you or suggest answers that lead to a higher risk group.</li>
<li>We do not suggest any product category before the risk profile is complete.</li>
</ul>
HTML],

  ['number' => '2.2', 'title' => 'Suitability',
   'summary' => 'Matching the product category to the person, and explaining it before you decide.',
   'body' => <<<'HTML'
<h4>Purpose</h4>
<p>To make sure that what we suggest fits your risk group, your need, your time frame and your eligibility, and that you understand it before you decide.</p>
<h4>Who is responsible</h4>
<p>Your relationship manager prepares the suggestion and the suitability note. A second person checks it for higher-risk categories such as Specialised Investment Funds, Portfolio Management Services and Alternative Investment Funds.</p>
<h4>Steps we follow</h4>
<ol>
<li><strong>Four checks.</strong> For every suggestion we check four things. Risk: the product’s risk label (the riskometer or risk band published by the provider) must fit your risk group. Time: the suggested holding period must fit when you need the money. Money: the amount must leave your emergency money and regular needs untouched. Eligibility: you must meet the minimum investment and investor conditions set by SEBI for that category.</li>
<li><strong>Explaining the product.</strong> We explain, in plain words, what the product invests in, its risks, its costs including the yearly cost (expense ratio), any exit charge (exit load), any lock-in period, how tax generally applies, and how easily you can take your money out.</li>
<li><strong>Our commission.</strong> We tell you that the product is offered under a Regular Plan or with distributor commission, and we share the commission we receive, including where another product in the same category pays us differently. See <a href="/commission-disclosure">Commission Disclosure</a>.</li>
<li><strong>Official documents.</strong> We give you the provider’s official documents, for example the Scheme Information Document and Key Information Memorandum for a mutual fund, or the Disclosure Document for Portfolio Management Services, and ask you to read them.</li>
<li><strong>Suitability note.</strong> We write a short note of why the suggestion fits you, and share it with you.</li>
<li><strong>Your decision.</strong> The decision to invest, and how much, is always yours. We do not take decisions for you and we hold no power to invest on your behalf.</li>
</ol>
<h4>Timelines</h4>
<ul>
<li>The suitability note is prepared before the transaction is placed.</li>
<li>The official documents are shared before you approve the transaction.</li>
</ul>
<h4>Records we keep</h4>
<ul>
<li>The suitability note, the documents shared and the date.</li>
<li>The commission disclosure made to you.</li>
</ul>
<h4>What we do not do</h4>
<ul>
<li>We do not promise or indicate any return, and we do not describe any product as safe or guaranteed.</li>
<li>We do not suggest a product because it pays us a higher commission.</li>
<li>We do not compare products using past performance alone.</li>
</ul>
HTML],

  ['number' => '2.3', 'title' => 'Unsuitability',
   'summary' => 'What we do when a product you ask for does not fit your risk group, time frame or eligibility.',
   'body' => <<<'HTML'
<h4>Purpose</h4>
<p>To protect you from investing in something that does not fit you without knowing it, and to keep a clear record when you choose to go ahead on your own decision.</p>
<h4>Who is responsible</h4>
<p>Your relationship manager identifies the mismatch and informs you. A Director reviews every case where a client goes ahead with a product marked as not suitable.</p>
<h4>When a product is treated as not suitable</h4>
<ul>
<li>Its risk label is higher than your risk group allows.</li>
<li>Its holding period or lock-in is longer than the time you can stay invested.</li>
<li>The amount would use up your emergency money, or would put too large a share of your savings in one product.</li>
<li>You do not meet the minimum investment or investor conditions set by SEBI for that category.</li>
</ul>
<h4>Steps we follow</h4>
<ol>
<li><strong>Tell you clearly.</strong> We inform you in writing that the product is not suitable for you, and give the reason in plain words.</li>
<li><strong>Do not encourage.</strong> We do not encourage the investment, and we point you to categories that do fit your risk group.</li>
<li><strong>Not eligible means no.</strong> If you do not meet the conditions set by SEBI, we do not process the request under any circumstances.</li>
<li><strong>If you still wish to go ahead.</strong> Where you are eligible but the product is above your risk group, and you still wish to invest on your own decision, we ask you for a written confirmation. It states that we informed you the product is not suitable, that you understand its risks, and that the decision is yours alone.</li>
<li><strong>Waiting time.</strong> We suggest that you take at least one day to think it over before giving that confirmation.</li>
<li><strong>Review.</strong> A Director reviews the case before the transaction is placed. Repeated cases for the same client lead to a fresh risk profile.</li>
</ol>
<h4>Timelines</h4>
<ul>
<li>You are informed of the mismatch before any transaction is placed.</li>
<li>The Director’s review is completed within 2 working days of your written confirmation.</li>
</ul>
<h4>Records we keep</h4>
<ul>
<li>Our written message to you, with the reason.</li>
<li>Your written confirmation, if you go ahead.</li>
<li>The Director’s review note.</li>
</ul>
<h4>What we do not do</h4>
<ul>
<li>We do not take a confirmation as a routine step to get around the risk profile.</li>
<li>We do not change your risk group to make a product fit.</li>
</ul>
HTML],

  ['number' => '2.4', 'title' => 'Goal Planning',
   'summary' => 'Understanding what you are investing for, so that the time frame and amount make sense.',
   'body' => <<<'HTML'
<h4>Purpose</h4>
<p>To link each investment to a need of yours, such as a child’s education, a home, retirement or building savings, so that the holding period and the amount are chosen with a reason.</p>
<h4>Important</h4>
<p>This is a discussion that forms part of our distribution service, and no separate fee is charged for it. It is not investment advice or a comprehensive financial plan. {company_name} is not registered with SEBI as an Investment Adviser.</p>
<h4>Who is responsible</h4>
<p>Your relationship manager.</p>
<h4>Steps we follow</h4>
<ol>
<li><strong>List your needs.</strong> We ask what you are investing for, when you will need the money, and roughly what it costs today.</li>
<li><strong>Order of importance.</strong> You tell us which needs matter most. Needs that cannot be postponed, such as education fees, are treated differently from those that can.</li>
<li><strong>Basics first.</strong> We ask whether you have emergency money set aside and adequate life and health insurance. We do not sell insurance under this registration, and we encourage you to have these basics in place before investing.</li>
<li><strong>Illustration.</strong> Using the calculators on this website, we show how prices may rise with time and how much may need to be invested each month or as a single amount. The rate of return and the rate of price rise used are assumptions that you choose. They are examples and not a forecast or a promise.</li>
<li><strong>Time frame.</strong> Each need is placed in a time band: short (up to 3 years), medium (3 to 7 years) or long (more than 7 years). The time band guides which product categories are discussed under Suitability.</li>
<li><strong>Record.</strong> We give you a short written summary of the needs, time bands and amounts discussed.</li>
<li><strong>Update.</strong> The summary is looked at again in every review and changed when your needs change.</li>
</ol>
<h4>Timelines</h4>
<ul>
<li>Done at onboarding, before the first investment where possible.</li>
<li>Looked at again at least once every 12 months.</li>
</ul>
<h4>Records we keep</h4>
<ul>
<li>The summary of needs, time bands and amounts, with the assumptions used and the date.</li>
</ul>
<h4>What we do not do</h4>
<ul>
<li>We do not present any illustration as an expected or assured result.</li>
<li>We do not use assumed rates above the limit set in our calculators.</li>
</ul>
HTML],

  ['number' => '3', 'title' => 'Financial and Non-Financial Transactions',
   'summary' => 'How your instructions are taken, checked, placed and confirmed. A financial transaction moves money. A non-financial transaction changes your details without moving money.',
   'body' => <<<'HTML'
<h4>Purpose</h4>
<p>To make sure every transaction is yours, is placed correctly and on time, and can be traced afterwards.</p>
<h4>Who is responsible</h4>
<p>Your relationship manager takes the instruction. The operations desk checks and places it. You approve it yourself.</p>
<h4>Financial transactions</h4>
<p>These are a purchase, a SIP (a fixed amount invested at regular intervals), a redemption (taking money out), a switch from one scheme to another, a regular transfer plan and a regular withdrawal plan.</p>
<ol>
<li><strong>Instruction.</strong> We act only on your instruction, given through Client Login, by email from your registered email address, on a signed form, or on a recorded line. We do not act on instructions from another person unless you have formally authorised them.</li>
<li><strong>Checks before placing.</strong> We check that KYC is valid, the risk profile is current, the suitability note is in place, the bank account is registered in your name, and the nomination is on record.</li>
<li><strong>Disclosure.</strong> For each purchase we confirm the plan type and the commission we receive.</li>
<li><strong>Your approval.</strong> You approve the transaction yourself, usually with a one-time password sent to your own mobile number or email address. We never ask you to share it.</li>
<li><strong>Payment.</strong> Money moves only from your own bank account to the fund house or product provider, and back to your own bank account. It never passes through our accounts. We do not accept cash.</li>
<li><strong>Cut-off times.</strong> Fund houses apply a daily cut-off time, and the price you get (the Net Asset Value, or NAV) depends on when your money reaches the fund house. We tell you the cut-off that applies.</li>
<li><strong>Confirmation.</strong> You receive a confirmation and an account statement directly from the fund house or its registrar. We check that the transaction went through as instructed and tell you if anything differs.</li>
<li><strong>SIPs.</strong> For a SIP we explain the bank mandate, the date, the amount, how to pause or stop it, and what happens if an instalment fails.</li>
<li><strong>Redemptions.</strong> Before a redemption we tell you about any exit charge and that tax may apply. The money is paid by the fund house into your registered bank account.</li>
</ol>
<h4>Non-financial transactions</h4>
<p>These are a change of bank account, address, mobile number, email address or nominee, a KYC update, a change in tax status, the transfer of units to a nominee or legal heir after a death (transmission), and requests for statements.</p>
<ol>
<li><strong>What is needed.</strong> We tell you which form and which proofs are required for your request.</li>
<li><strong>Check.</strong> We check that the papers are complete and signed by all holders as required.</li>
<li><strong>Submit and follow up.</strong> We submit the request to the fund house, registrar or product provider and follow up until it is completed.</li>
<li><strong>Protection for sensitive changes.</strong> For a change of bank account, mobile number or email address, the fund house sends an alert to your old and new contact details. We ask you to tell us at once if you receive an alert you did not expect.</li>
<li><strong>Confirmation.</strong> We confirm to you in writing when the change is done.</li>
</ol>
<h4>Timelines</h4>
<ul>
<li>A complete financial instruction received before the cut-off is placed the same working day.</li>
<li>A complete non-financial request is submitted within 2 working days.</li>
<li>We tell you within 1 working day if a transaction is rejected or papers are incomplete.</li>
</ul>
<h4>Records we keep</h4>
<ul>
<li>Your instruction, the checks made and the time it was placed.</li>
<li>The confirmation from the provider.</li>
<li>Forms and proofs for every non-financial request.</li>
</ul>
<h4>What we do not do</h4>
<ul>
<li>We do not place any transaction without your instruction and approval.</li>
<li>We do not hold your money, cheques made out to us, or signed blank forms.</li>
<li>We do not suggest switching or redeeming just to create new transactions.</li>
</ul>
HTML],

  ['number' => '4', 'title' => 'Review and Rebalancing',
   'summary' => 'Looking at your investments together at regular intervals. Rebalancing means bringing your mix of investments back to the level of risk you chose, after markets have moved it.',
   'body' => <<<'HTML'
<h4>Purpose</h4>
<p>To check regularly that your investments still fit your risk group, your needs and your time frame, and to suggest changes only when they are in your interest.</p>
<h4>Who is responsible</h4>
<p>Your relationship manager conducts the review. The operations desk prepares the statement of holdings.</p>
<h4>When we review</h4>
<ul>
<li>At least once every 12 months for every client.</li>
<li>Every 6 months for clients holding higher-risk categories, such as Specialised Investment Funds, Portfolio Management Services or Alternative Investment Funds.</li>
<li>Whenever your situation, your needs or your risk group changes, or when you ask.</li>
<li>When a scheme you hold changes in an important way, for example a merger, a change in what it invests in, or a change in its risk label.</li>
</ul>
<h4>Steps we follow</h4>
<ol>
<li><strong>Statement.</strong> We prepare a statement of what you hold, what you invested and its present value.</li>
<li><strong>Risk and needs.</strong> We repeat the risk profile if it is due, and look again at your needs and time bands.</li>
<li><strong>Present mix against chosen mix.</strong> We compare the share of your money in each type of investment, such as shares (equity), bonds (debt) and others, with the mix that fits your risk group.</li>
<li><strong>When rebalancing is suggested.</strong> We suggest rebalancing when a type of investment has moved more than 5 percentage points away from the chosen mix, or when a need is within 3 years and its money should move to lower-risk categories.</li>
<li><strong>Cost of change.</strong> Before any change we explain the exit charges and the taxes that may apply, and we prefer to rebalance through new investments where that is possible.</li>
<li><strong>Details check.</strong> We confirm that your nominee, bank account and contact details are up to date, and that your KYC is valid.</li>
<li><strong>Your decision.</strong> We share a written review note. No change is made without your instruction, and each change follows the transaction steps above.</li>
</ol>
<h4>Timelines</h4>
<ul>
<li>The review is offered within 30 days of its due date.</li>
<li>The review note is shared within 7 working days of the review conversation.</li>
</ul>
<h4>Records we keep</h4>
<ul>
<li>The statement used, the review note, the suggestions made and your decision.</li>
<li>The date the review was offered, and if you chose not to take it.</li>
</ul>
<h4>What we do not do</h4>
<ul>
<li>We do not suggest a change only because of recent performance or market news.</li>
<li>We do not move your money from one scheme to another to earn commission.</li>
</ul>
HTML],

  ['number' => '5', 'title' => 'Documentation and Record Keeping',
   'summary' => 'What we keep on record, for how long, who can see it and how it is protected.',
   'body' => <<<'HTML'
<h4>Purpose</h4>
<p>To be able to show, at any time, what was explained to you, what you decided and what was done, and to protect your personal information.</p>
<h4>Who is responsible</h4>
<p>The operations desk maintains the records. A Director is responsible for their safety and for access to them.</p>
<h4>What we keep</h4>
<table>
<thead><tr><th>Stage</th><th>Records</th></tr></thead>
<tbody>
<tr><td>Onboarding and KYC</td><td>Disclosures made, KYC form and proofs, bank proof, tax residency declaration, nomination or opt-out, consent</td></tr>
<tr><td>Risk Assessment</td><td>Risk questionnaires and results, suitability notes, unsuitability messages and confirmations, summary of needs</td></tr>
<tr><td>Transactions</td><td>Instructions, checks, confirmations, forms and proofs for changes of details</td></tr>
<tr><td>Review and Rebalancing</td><td>Statements, review notes, suggestions and decisions</td></tr>
<tr><td>Throughout</td><td>Important emails and letters, complaints and how they were resolved</td></tr>
</tbody>
</table>
<h4>How we keep it</h4>
<ol>
<li><strong>Form.</strong> Records are kept electronically, with paper originals stored where the rules require them.</li>
<li><strong>How long.</strong> Records are kept for at least five years after the end of our relationship with you or after the transaction, whichever is later, and for longer where a law, a regulator or an open complaint requires it.</li>
<li><strong>Who can see them.</strong> Only the people who need a record to serve you can open it. Access is by individual sign-in, and it is removed when a person leaves or changes role.</li>
<li><strong>Protection.</strong> Electronic records are protected with passwords and backed up regularly. Paper records are kept in locked storage.</li>
<li><strong>Sharing.</strong> Your information is shared only with the fund houses, registrars, KYC agencies and product providers needed to carry out your instructions, and with regulators or authorities when the law requires it. It is never sold.</li>
<li><strong>Your rights.</strong> You can ask for a copy of your records, ask us to correct a mistake, or withdraw consent for updates, by writing to <a href="mailto:{email}">{email}</a>.</li>
<li><strong>Disposal.</strong> When the keeping period ends, paper records are shredded and electronic records are deleted so that they cannot be recovered.</li>
<li><strong>If something goes wrong.</strong> If your personal information is lost or seen by someone who should not see it, we will tell you and the authorities as the law requires.</li>
</ol>
<h4>Timelines</h4>
<ul>
<li>A copy of your records is provided within 7 working days of your request.</li>
<li>A correction is made within 7 working days of receiving proof of the correct detail.</li>
</ul>
<h4>What we do not do</h4>
<ul>
<li>We do not keep your passwords, one-time passwords or card details.</li>
<li>We do not use your information for any purpose other than serving you, unless you have agreed.</li>
</ul>
HTML],
];
