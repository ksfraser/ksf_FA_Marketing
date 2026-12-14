# UC-MKT-001 — Social Media push (for sales etc)

@BABOK Related: UC-MKT-001, BR-MKT-001

Status: Approved — design only
Module: ksf_FA_Marketing

## Summary

Push a social media post tied to a sales or one-day sale campaign. Supports
CRM / Mautic / WooCommerce integration decision pending.

## Actors

- Marketing administrator

## Preconditions

- A sales order or campaign exists.
- Social channel credentials are configured.

## Main flow

1. Admin creates the post content and selects target channel(s).
2. System pushes the post to the selected social channel(s).
3. Post result (published / failed) is recorded against the campaign.

## Alternate flows

- **2a. Channel credentials missing**: push is queued, admin alerted.

## Postconditions

- The post is live on the selected channel(s) and linked to the campaign.

## Acceptance Criteria

- **UC-MKT-001-001**: Social media post is published to selected channel.
- **UC-MKT-001-002**: Post result (published / failed) is recorded against campaign.

## Relationships

**Parent:** `ksf_FA_Marketing/ProjectDcs/BR-MKT-001-marketing-template.md`
**Children:** _none_
**Requirements covered:** BR-MKT-001
**Tests:** UAT-MKT-001
