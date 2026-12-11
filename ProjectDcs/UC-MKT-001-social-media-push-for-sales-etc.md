# UC-MKT-001 — Social Media push (for sales etc)
@BABOK Related: UC-MKT-001, BR-MKT-001
Status: Draft — design only
Module: ksf_FA_Marketing
## Summary
Push a social-media post tied to a sale or one-day sale campaign (CRM /
Mautic / WooCommerce integration decision pending).

## Actors
- Marketing administrator

## Preconditions
- A sale or campaign exists; social channel credentials configured.

## Main flow
1. Admin creates the post content and selects target channel(s).
2. System pushes the post to the selected social channel(s).
3. Post result (published / failed) is recorded against the campaign.

## Alternate flows
- **2a. Channel credentials missing:** push is queued, admin alerted.

## Postconditions
- The post is live on the selected channel(s) and linked to the campaign.

## Acceptance
- Social push per UAT-MKT-001.

## Relationships
**Parent:** `ksf_FA_Marketing/ProjectDcs/BR/BR-MKT-001-marketing-template.md`
**Children:** _none_
**Requirements covered:** BR-MKT-001
**Tests:** UAT-MKT-001
