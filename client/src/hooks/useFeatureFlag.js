import { useQuery } from "@tanstack/react-query";
import { useAuthUser } from "./useAuthUser";

const fetchAllFlags = async () => {
  const res = await fetch("/node/feature-flags/me", {
    credentials: "include",
  });
  if (!res.ok) {
    if (res.status === 401) {
      // Not logged in, default to enabled for guest users
      return {};
    }
    throw new Error("Network response was not ok");
  }
  const data = await res.json();
  return data.data.flags;
};

export function useFeatureFlag(flagName) {
  const { user, loading: userLoading } = useAuthUser();

  const {
    data: flags,
    isLoading: flagsLoading,
    error,
  } = useQuery({
    queryKey: ["featureFlags", user?.user_id],
    queryFn: fetchAllFlags,
    enabled: !userLoading, // only fetch when we know if a user exists or not
    staleTime: 5 * 60 * 1000, // 5 minutes
    refetchOnWindowFocus: true,
  });

  const isLoading = userLoading || flagsLoading;

  if (isLoading) {
    return { isEnabled: false, reason: null, isLoading: true };
  }

  if (error) {
    // Fail closed for safety if the API fails
    return {
      isEnabled: false,
      reason: "Failed to check feature status.",
      isLoading: false,
    };
  }

  const flag = flags ? flags[flagName] : undefined;

  // If flag is not defined in the response, it means it's not in the DB.
  // We default to enabled as per backend logic.
  const isEnabled = flag ? flag.enabled : true;
  const reason = flag ? flag.reason : null;

  return { isEnabled, reason, isLoading: false };
}
