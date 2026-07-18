import React, { useEffect, useState } from 'react';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faDatabase, faExternalLinkAlt } from '@fortawesome/free-solid-svg-icons';
import { ServerContext } from '@/state/server';
import GreyRowBox from '@/components/elements/GreyRowBox';
import { LinkButton } from '@/components/elements/Button';
import http from '@/api/http';
import tw from 'twin.macro';

/**
 * Renders one "Open in phpMyAdmin" quick-action row per database the server
 * actually has. Nothing renders at all if the server has no databases yet,
 * or if the admin hasn't configured a phpMyAdmin URL for this extension.
 *
 * Slotted into Server.Databases.AfterContent (see Components.yml) - Blueprint
 * doesn't expose a per-row slot inside the native database list (only
 * whole-block Before/AfterContent), and the native row's markup has no stable
 * selectors to hook into safely, so this renders directly beneath the real
 * list instead of literally inside each row. Same button/row styling as the
 * native Eye/Trash actions, so it reads as part of the same UI.
 */
export default () => {
    const databases = ServerContext.useStoreState((state) => state.databases.data);
    const [phpMyAdminUrl, setPhpMyAdminUrl] = useState<string | null>(null);

    useEffect(() => {
        http.get('/api/client/extensions/pmalink/config')
            .then(({ data }) => setPhpMyAdminUrl(data?.phpmyadmin_url ? data.phpmyadmin_url : null))
            .catch((error) => console.error(error));
    }, []);

    if (!phpMyAdminUrl || databases.length === 0) {
        return null;
    }

    return (
        <>
            {databases.map((database) => {
                // phpMyAdmin removed URL-based credential prefill (pma_username/
                // pma_password) in 4.9.0 (2019) as a security fix, and `server`
                // is a numeric index into $cfg['Servers'], not an arbitrary
                // host string - so neither ever did anything useful here. `db`
                // is still genuinely supported (see phpMyAdmin's own FAQ 4.8)
                // and deep-links straight to the right database once the user
                // logs in by hand.
                const url = `${phpMyAdminUrl}/index.php?db=${encodeURIComponent(database.name)}`;

                return (
                    <GreyRowBox key={database.id} $hoverable={false} css={tw`mb-2 mt-1`}>
                        <div css={tw`hidden md:block`}>
                            <FontAwesomeIcon icon={faDatabase} fixedWidth />
                        </div>
                        <div css={tw`flex-1 ml-4`}>
                            <p css={tw`text-sm text-neutral-300`}>
                                Quick access &mdash; <span css={tw`text-neutral-100`}>{database.name}</span>
                            </p>
                        </div>
                        <div css={tw`ml-8`}>
                            <LinkButton href={url} target={'_blank'} rel={'noopener noreferrer'} isSecondary>
                                <FontAwesomeIcon icon={faExternalLinkAlt} fixedWidth css={tw`mr-2`} />
                                Open in phpMyAdmin
                            </LinkButton>
                        </div>
                    </GreyRowBox>
                );
            })}
        </>
    );
};
