import React from 'react';
import { useFeatureFlag } from '../../hooks/useFeatureFlag';
import DisabledFeature from '../../pages/DisabledFeature';

export function withFeatureFlag(WrappedComponent, flagName, featureDisplayName) {
    return function(props) {
        const { isEnabled, reason, isLoading } = useFeatureFlag(flagName);

        if (isLoading) {
            return <div className="loading-state">Loading...</div>;
        }

        if (!isEnabled) {
            return <DisabledFeature reason={reason} featureName={featureDisplayName} />;
        }

        return <WrappedComponent {...props} />;
    };
}
